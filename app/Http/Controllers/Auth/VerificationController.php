<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\InvitationLinkService;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Muestra la pagina de verificacion pendiente.
     */
    public function show()
    {
        return auth()->user()->hasVerifiedEmail()
            ? redirect($this->safeIntendedUrl())
            : view('auth.verify-email');
    }

    /**
     * Verifica el email del usuario.
     */
    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($this->safeIntendedUrl());
        }

        if ($request->user()->markEmailAsVerified()) {
            ActivityLog::log('email_verified', $request->user());
            event(new Verified($request->user()));
        }

        $message = 'Tu correo electronico ha sido verificado.';

        // Si el usuario fue invitado desde el arbol y se registro por su
        // cuenta, vincularlo ahora (email ya probado) con su perfil invitado
        $linkedPerson = app(InvitationLinkService::class)
            ->linkPendingInvitation($request->user()->fresh());
        if ($linkedPerson) {
            $message .= ' ' . __('Ademas, tu cuenta fue vinculada al perfil que tu familia creo para ti en el arbol.');
        }

        // Un usuario recien verificado que no ha completado su primer login
        // debe ir a la pagina de bienvenida, no al dashboard
        if (!$request->user()->first_login_completed) {
            return redirect()->route('welcome.first')
                ->with('success', $message);
        }

        return redirect($this->safeIntendedUrl())
            ->with('success', $message);
    }

    /**
     * Reenvia el correo de verificacion.
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($this->safeIntendedUrl());
        }

        // Regenerar el codigo de verificacion
        $user = $request->user();
        $user->confirmation_code = \Illuminate\Support\Str::random(6);
        $user->save();

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Se ha enviado un nuevo enlace de verificacion a tu correo.');
    }

    /**
     * Verifica usando codigo (alternativo).
     */
    public function verifyWithCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = $request->user();

        if ($user->confirmation_code !== $request->code) {
            return back()->withErrors(['code' => 'El codigo ingresado es incorrecto.']);
        }

        $user->markEmailAsVerified();
        $user->confirmation_code = null;
        $user->save();

        ActivityLog::log('email_verified', $user);
        event(new Verified($user));

        $message = 'Tu correo electronico ha sido verificado.';

        $linkedPerson = app(InvitationLinkService::class)
            ->linkPendingInvitation($user->fresh());
        if ($linkedPerson) {
            $message .= ' ' . __('Ademas, tu cuenta fue vinculada al perfil que tu familia creo para ti en el arbol.');
        }

        if (!$user->first_login_completed) {
            return redirect()->route('welcome.first')
                ->with('success', $message);
        }

        return redirect()->route('dashboard')
            ->with('success', $message);
    }

    /**
     * Obtiene la URL intended limpiando rutas AJAX/polling
     * que no deben ser destino post-verificacion.
     */
    private function safeIntendedUrl(): string
    {
        $intended = session()->pull('url.intended', route('dashboard'));

        if (str_contains($intended, '/call/') ||
            str_contains($intended, '/api/') ||
            str_contains($intended, '/poll') ||
            str_contains($intended, '/presence') ||
            str_contains($intended, '/unread')) {
            return route('dashboard');
        }

        return $intended;
    }
}
