<?php

namespace Plugin\SocialLogin\Services;

use App\Models\ActivityLog;
use App\Models\Person;
use App\Models\User;
use App\Plugins\Models\Plugin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Plugin\SocialLogin\Models\SocialAccount;

class SocialAuthService
{
    protected array $settings;

    public function __construct()
    {
        $plugin = Plugin::where('slug', 'social-login')->first();
        $this->settings = $plugin?->settings ?? [];
    }

    public function isProviderEnabled(string $provider): bool
    {
        return !empty($this->settings["{$provider}_enabled"])
            && !empty($this->settings["{$provider}_client_id"]);
    }

    public function getEnabledProviders(): array
    {
        $enabled = [];
        foreach (['google', 'microsoft', 'facebook'] as $provider) {
            if ($this->isProviderEnabled($provider)) {
                $enabled[] = $provider;
            }
        }
        return $enabled;
    }

    public function handleCallback(string $provider, SocialiteUser $socialiteUser): User
    {
        // 1. Check if social account already exists
        $socialAccount = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialiteUser->getId())
            ->first();

        if ($socialAccount) {
            $this->updateSocialAccount($socialAccount, $socialiteUser);

            ActivityLog::log('oauth_login', $socialAccount->user, null, [
                'provider' => $provider,
            ]);

            return $socialAccount->user;
        }

        // 2. Check if email matches existing user
        $email = $socialiteUser->getEmail();

        if ($email && ($this->settings['link_existing_accounts'] ?? true)) {
            $existingUser = User::where('email', $email)->first();

            if ($existingUser) {
                // No vincular a una cuenta existente si el proveedor no confirma
                // que el email esta verificado: de lo contrario, un proveedor que
                // devuelva un email no verificado (controlado por un atacante)
                // permitiria tomar control de una cuenta con contraseña.
                if (!$this->providerEmailIsVerified($provider, $socialiteUser)) {
                    throw new \Exception(__('Tu proveedor no confirma que este correo este verificado, por lo que no podemos vincularlo a una cuenta existente. Inicia sesion con tu contraseña y vincula la cuenta desde tu perfil.'));
                }

                $this->linkAccountToUser($existingUser, $provider, $socialiteUser);

                ActivityLog::log('oauth_login', $existingUser, null, [
                    'provider' => $provider,
                    'linked' => true,
                ]);

                return $existingUser;
            }
        }

        // 3. Create new user if allowed
        if (!($this->settings['auto_create_users'] ?? true)) {
            throw new \Exception(__('No se permite el registro automatico con este proveedor.'));
        }

        if (!$email) {
            throw new \Exception(__('El proveedor OAuth no proporciono un email.'));
        }

        return $this->createUserFromSocial($provider, $socialiteUser);
    }

    public function linkAccountToUser(User $user, string $provider, SocialiteUser $socialiteUser): SocialAccount
    {
        return SocialAccount::create([
            'user_id' => $user->id,
            'provider' => $provider,
            'provider_id' => $socialiteUser->getId(),
            'provider_email' => $socialiteUser->getEmail(),
            'provider_name' => $socialiteUser->getName(),
            'avatar_url' => $socialiteUser->getAvatar(),
            'access_token' => $socialiteUser->token ? encrypt($socialiteUser->token) : null,
            'refresh_token' => ($socialiteUser->refreshToken ?? null) ? encrypt($socialiteUser->refreshToken) : null,
            'token_expires_at' => isset($socialiteUser->expiresIn)
                ? now()->addSeconds($socialiteUser->expiresIn)
                : null,
        ]);
    }

    protected function createUserFromSocial(string $provider, SocialiteUser $socialiteUser): User
    {
        return DB::transaction(function () use ($provider, $socialiteUser) {
            $name = $socialiteUser->getName() ?? '';
            [$firstName, $patronymic] = $this->splitName($name);

            // Create user
            $user = User::create([
                'email' => $socialiteUser->getEmail(),
                'password' => Hash::make(Str::random(32)),
                'language' => app()->getLocale(),
                'privacy_level' => 'extended_family',
                // Solo auto-verificar el email si el proveedor confirma que esta
                // verificado (no confiar ciegamente en el email del proveedor).
                'email_verified_at' => (($this->settings['auto_verify_email'] ?? true)
                    && $this->providerEmailIsVerified($provider, $socialiteUser)) ? now() : null,
                'first_login_completed' => false,
            ]);

            // Si el email (verificado por el proveedor) tiene una invitacion
            // pendiente del arbol, vincular con la Person invitada en vez de
            // crear una nueva desconectada
            $person = app(\App\Services\InvitationLinkService::class)
                ->linkPendingInvitation($user);

            if (!$person) {
                // Create person record
                $person = Person::create([
                    'first_name' => $firstName,
                    'patronymic' => $patronymic,
                    'email' => $user->email,
                    'privacy_level' => 'extended_family',
                    'is_living' => true,
                    'created_by' => $user->id,
                    'user_id' => $user->id,
                ]);

                $user->update(['person_id' => $person->id]);
            }

            // Link social account
            $this->linkAccountToUser($user, $provider, $socialiteUser);

            ActivityLog::log('oauth_register', $user, null, [
                'provider' => $provider,
            ]);

            return $user->fresh();
        });
    }

    protected function updateSocialAccount(SocialAccount $account, SocialiteUser $socialiteUser): void
    {
        $data = [
            'provider_email' => $socialiteUser->getEmail(),
            'provider_name' => $socialiteUser->getName(),
            'avatar_url' => $socialiteUser->getAvatar(),
        ];

        if ($socialiteUser->token) {
            $data['access_token'] = encrypt($socialiteUser->token);
        }

        if ($socialiteUser->refreshToken ?? null) {
            $data['refresh_token'] = encrypt($socialiteUser->refreshToken);
        }

        if (isset($socialiteUser->expiresIn)) {
            $data['token_expires_at'] = now()->addSeconds($socialiteUser->expiresIn);
        }

        $account->update($data);
    }

    /**
     * ¿El proveedor OAuth confirma que el email esta verificado?
     *
     * Solo se debe vincular a una cuenta existente (o auto-verificar) cuando el
     * proveedor lo garantiza. Google puede devolver emails NO verificados
     * (email_verified=false), lo que sin esta comprobacion permitiria account
     * takeover. Facebook y Microsoft solo entregan el email de la identidad
     * verificada de la cuenta.
     */
    protected function providerEmailIsVerified(string $provider, SocialiteUser $socialiteUser): bool
    {
        if (empty($socialiteUser->getEmail())) {
            return false;
        }

        // Datos crudos del proveedor (no forman parte del contrato de Socialite).
        $raw = [];
        if (method_exists($socialiteUser, 'getRaw')) {
            $raw = $socialiteUser->getRaw() ?? [];
        } elseif (isset($socialiteUser->user) && is_array($socialiteUser->user)) {
            $raw = $socialiteUser->user;
        }

        switch ($provider) {
            case 'google':
                // Confiar solo si el flag es explicitamente verdadero.
                $flag = $raw['email_verified'] ?? $raw['verified_email'] ?? null;
                return $flag === true || $flag === 'true' || $flag === 1 || $flag === '1';

            case 'facebook':
                // Facebook solo devuelve el email cuando esta verificado.
                return true;

            case 'microsoft':
                // El email es la identidad verificada de la cuenta Microsoft.
                return true;

            default:
                // Proveedor desconocido: ser conservador.
                return false;
        }
    }

    protected function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), 2);
        $firstName = $parts[0] ?? '';
        $patronymic = $parts[1] ?? '';

        return [$firstName, $patronymic];
    }
}
