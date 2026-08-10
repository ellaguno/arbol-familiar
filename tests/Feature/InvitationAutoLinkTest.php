<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Person;
use App\Models\User;
use App\Services\InvitationLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cubre el bug de la usuaria invitada desde su perfil del arbol que se
 * registro por su cuenta con el mismo correo y quedo con una Person nueva
 * desconectada del arbol.
 */
class InvitationAutoLinkTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvitedPerson(string $email): array
    {
        $inviter = User::factory()->create();
        $invitedPerson = Person::factory()->create([
            'email' => $email,
            'user_id' => null,
            'created_by' => $inviter->id,
            'consent_status' => 'pending',
        ]);
        $invitation = Invitation::create([
            'inviter_id' => $inviter->id,
            'person_id' => $invitedPerson->id,
            'email' => $email,
            'status' => 'sent',
        ]);

        return [$inviter, $invitedPerson, $invitation];
    }

    public function test_service_links_verified_user_with_pending_invitation(): void
    {
        [$inviter, $invitedPerson, $invitation] = $this->makeInvitedPerson('invitada@example.com');

        // Usuaria que se registro por su cuenta: user verificado + person dummy
        $user = User::factory()->create(['email' => 'invitada@example.com']);
        $dummy = Person::factory()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
        ]);
        $user->update(['person_id' => $dummy->id]);

        $linked = app(InvitationLinkService::class)->linkPendingInvitation($user->fresh());

        $this->assertNotNull($linked);
        $this->assertSame($invitedPerson->id, $linked->id);
        $this->assertSame($invitedPerson->id, $user->fresh()->person_id);
        $this->assertSame($user->id, $invitedPerson->fresh()->user_id);
        $this->assertSame('approved', $invitedPerson->fresh()->consent_status);
        $this->assertSame('accepted', $invitation->fresh()->status);
        // La person dummy se elimina (soft delete)
        $this->assertSoftDeleted('persons', ['id' => $dummy->id]);
        // El invitador recibe notificacion
        $this->assertDatabaseHas('messages', [
            'recipient_id' => $inviter->id,
            'related_person_id' => $invitedPerson->id,
        ]);
    }

    public function test_service_does_not_link_unverified_user(): void
    {
        [, $invitedPerson] = $this->makeInvitedPerson('invitada@example.com');

        $user = User::factory()->unverified()->create(['email' => 'invitada@example.com']);

        $linked = app(InvitationLinkService::class)->linkPendingInvitation($user);

        $this->assertNull($linked);
        $this->assertNull($invitedPerson->fresh()->user_id);
    }

    public function test_service_does_not_replace_person_with_family_ties(): void
    {
        [, $invitedPerson] = $this->makeInvitedPerson('invitada@example.com');

        $user = User::factory()->create(['email' => 'invitada@example.com']);
        $ownPerson = Person::factory()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
        ]);
        $user->update(['person_id' => $ownPerson->id]);

        // Darle lazos familiares reales a la person actual
        $spouse = Person::factory()->create(['gender' => 'F', 'created_by' => $user->id]);
        \App\Models\Family::create([
            'husband_id' => $ownPerson->id,
            'wife_id' => $spouse->id,
            'created_by' => $user->id,
        ]);

        $linked = app(InvitationLinkService::class)->linkPendingInvitation($user->fresh());

        $this->assertNull($linked);
        $this->assertSame($ownPerson->id, $user->fresh()->person_id);
        $this->assertNull($invitedPerson->fresh()->user_id);
    }

    public function test_email_verification_triggers_auto_link(): void
    {
        [, $invitedPerson] = $this->makeInvitedPerson('invitada@example.com');

        $user = User::factory()->unverified()->create([
            'email' => 'invitada@example.com',
            'confirmation_code' => 'ABC123',
        ]);
        $dummy = Person::factory()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
        ]);
        $user->update(['person_id' => $dummy->id]);

        $this->actingAs($user)
            ->post(route('verification.verify.code'), ['code' => 'ABC123'])
            ->assertRedirect();

        $this->assertSame($invitedPerson->id, $user->fresh()->person_id);
        $this->assertSame($user->id, $invitedPerson->fresh()->user_id);
        $this->assertSoftDeleted('persons', ['id' => $dummy->id]);
    }

    public function test_resend_invitation_relinks_existing_user_with_dummy_person(): void
    {
        // Escenario real: se invito a la persona, ella se registro por su
        // cuenta (dummy) ANTES del fix, y el invitador pulsa "Reenviar
        // invitacion" en la edicion de la persona
        [$inviter, $invitedPerson, $invitation] = $this->makeInvitedPerson('invitada@example.com');

        $user = User::factory()->create(['email' => 'invitada@example.com']);
        $dummy = Person::factory()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
        ]);
        $user->update(['person_id' => $dummy->id]);

        $response = $this->actingAs($inviter)
            ->post(route('persons.send-invitation', $invitedPerson), [], [
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ]);

        $response->assertOk()->assertJson(['success' => true]);

        $this->assertSame($invitedPerson->id, $user->fresh()->person_id);
        $this->assertSame($user->id, $invitedPerson->fresh()->user_id);
        $this->assertSame('pending', $invitedPerson->fresh()->consent_status);
        $this->assertSame('accepted', $invitation->fresh()->status);
        $this->assertSoftDeleted('persons', ['id' => $dummy->id]);
        // Mensaje interno de consentimiento con accion requerida
        $this->assertDatabaseHas('messages', [
            'recipient_id' => $user->id,
            'type' => 'consent_request',
            'action_status' => 'pending',
        ]);
    }

    public function test_register_warns_about_pending_invitation(): void
    {
        $this->withoutVite();
        $this->makeInvitedPerson('invitada@example.com');

        $response = $this->post(route('register'), [
            'email' => 'invitada@example.com',
            'email_confirmation' => 'invitada@example.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'first_name' => 'Ana',
            'patronymic' => 'Lopez',
            'gender' => 'F',
            'privacy_accepted' => true,
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertStringContainsString('invitacion', session('success'));
    }
}
