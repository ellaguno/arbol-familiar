<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Message;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Vincula usuarios con la Person de una invitacion pendiente.
 *
 * Cubre el caso de quien fue invitado desde su perfil del arbol pero, en vez
 * de usar el enlace de la invitacion, se registro por su cuenta con el mismo
 * correo (registro normal o social). Sin esta vinculacion el registro crea una
 * Person nueva sin familia y el usuario entra a un arbol vacio.
 *
 * La vinculacion solo se ejecuta cuando el email del usuario esta verificado:
 * vincular antes permitiria apoderarse de un perfil ajeno registrandose con
 * un correo invitado que no se controla.
 */
class InvitationLinkService
{
    /**
     * Busca una invitacion pendiente para el email del usuario y, si es
     * seguro, vincula al usuario con la Person invitada. La Person "dummy"
     * creada durante el registro se elimina si no tiene lazos familiares.
     *
     * @return Person|null La Person vinculada, o null si no habia invitacion
     *                     aplicable o no era seguro vincular.
     */
    public function linkPendingInvitation(User $user): ?Person
    {
        if (!$user->email_verified_at) {
            return null;
        }

        $invitation = Invitation::where('email', $user->email)
            ->pending()
            ->latest('created_at')
            ->first();

        if (!$invitation) {
            return null;
        }

        $person = $invitation->person;

        // La Person invitada debe existir y estar libre (o ya ser suya)
        if (!$person || ($person->user_id && $person->user_id !== $user->id)) {
            return null;
        }

        if ($person->user_id === $user->id && $user->person_id === $person->id) {
            // Ya estaba vinculado; solo cerrar la invitacion
            $invitation->accept();
            return $person;
        }

        // Si el usuario ya tiene otra Person, solo re-vincular si es "dummy"
        // (sin lazos familiares); si tiene familia real no se toca nada.
        $oldPerson = null;
        if ($user->person_id && $user->person_id !== $person->id) {
            $current = $user->person;
            if ($current) {
                $hasFamily = $current->familiesAsChild()->exists()
                    || $current->familiesAsSpouse()->exists();
                if ($hasFamily) {
                    return null;
                }
                $oldPerson = $current;
            }
        }

        return DB::transaction(function () use ($user, $person, $invitation, $oldPerson) {
            if ($oldPerson) {
                $oldPerson->update(['user_id' => null]);
            }

            $user->update(['person_id' => $person->id]);
            $person->update([
                'user_id' => $user->id,
                'consent_status' => 'approved',
                'consent_responded_at' => now(),
            ]);

            if ($oldPerson
                && !$oldPerson->familiesAsChild()->exists()
                && !$oldPerson->familiesAsSpouse()->exists()) {
                $oldPerson->delete();
            }

            $invitation->accept();

            ActivityLog::log('consent_invitation_accepted', $user, $person, [
                'invitation_id' => $invitation->id,
                'auto_linked' => true,
            ]);

            if ($invitation->inviter_id) {
                Message::create([
                    'recipient_id' => $invitation->inviter_id,
                    'type' => 'system',
                    'subject' => __(':name acepto tu invitacion', ['name' => $person->full_name]),
                    'body' => __(':name se registro con el correo invitado y su cuenta fue vinculada automaticamente a su perfil del arbol.', [
                        'name' => $person->full_name,
                    ]),
                    'related_person_id' => $person->id,
                    'action_required' => false,
                    'created_at' => now(),
                ]);
            }

            return $person;
        });
    }

    /**
     * ¿Hay una invitacion pendiente para este email cuya Person siga libre?
     * Util para avisar durante el registro sin ejecutar la vinculacion.
     */
    public function hasPendingInvitationFor(string $email): bool
    {
        return Invitation::where('email', $email)
            ->pending()
            ->whereHas('person', fn ($q) => $q->whereNull('user_id'))
            ->exists();
    }
}
