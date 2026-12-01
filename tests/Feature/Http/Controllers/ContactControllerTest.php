<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_saves_an_uploaded_photo_and_ignores_submitted_owner_id(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user)->post(route('contacts.store'), [
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'email' => 'maria@example.com',
            'type' => 'Pessoal',
            'notes' => 'Contato de teste',
            'user_id' => $otherUser->id,
            'photo' => UploadedFile::fake()->image('contact.png'),
        ]);

        $response->assertRedirect(route('contacts.index'))
            ->assertSessionHas('success', 'Contato cadastrado com sucesso!');

        $contact = Contact::query()->where('name', 'Maria Silva')->firstOrFail();

        $this->assertSame($user->id, $contact->user_id);
        $this->assertSame('contacts', dirname($contact->photo));
        Storage::disk('public')->assertExists($contact->photo);
    }

    public function test_update_replaces_the_photo_without_changing_the_contact_owner(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $oldPhotoPath = 'contacts/old-photo.png';
        Storage::disk('public')->put($oldPhotoPath, 'old photo');
        $contact = $user->contacts()->create([
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'email' => 'maria@example.com',
            'type' => 'Pessoal',
            'photo' => $oldPhotoPath,
        ]);

        $response = $this->actingAs($user)->patch(route('contacts.update', $contact), [
            'name' => 'Maria Silva Atualizada',
            'phone' => '11999999999',
            'email' => 'maria@example.com',
            'type' => 'Pessoal',
            'user_id' => $otherUser->id,
            'photo' => UploadedFile::fake()->image('new-photo.png'),
        ]);

        $response->assertRedirect(route('contacts.index'))
            ->assertSessionHas('update', 'Contato atualizado com sucesso!');
        $contact->refresh();

        $this->assertSame($user->id, $contact->user_id);
        $this->assertNotSame($oldPhotoPath, $contact->photo);
        Storage::disk('public')->assertExists($contact->photo);
        Storage::disk('public')->assertMissing($oldPhotoPath);
    }

    public function test_update_keeps_the_existing_photo_when_no_new_photo_is_uploaded(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $photoPath = 'contacts/current-photo.png';
        Storage::disk('public')->put($photoPath, 'current photo');
        $contact = $user->contacts()->create([
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'type' => 'Pessoal',
            'photo' => $photoPath,
        ]);

        $response = $this->actingAs($user)->patch(route('contacts.update', $contact), [
            'name' => 'Maria Silva Atualizada',
            'phone' => '11999999999',
            'type' => 'Pessoal',
        ]);

        $response->assertRedirect(route('contacts.index'));

        $this->assertSame($photoPath, $contact->refresh()->photo);
        Storage::disk('public')->assertExists($photoPath);
    }

    public function test_destroy_flashes_a_delete_notification(): void
    {
        $user = User::factory()->create();
        Storage::fake('public');
        Storage::disk('public')->put('contacts/delete-photo.png', 'photo');
        $contact = $user->contacts()->create([
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'type' => 'Pessoal',
            'photo' => 'contacts/delete-photo.png',
        ]);

        $response = $this->actingAs($user)->delete(route('contacts.destroy', $contact));

        $response->assertRedirect(route('contacts.index'))
            ->assertSessionHas('delete', 'Contato removido com sucesso!');
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
        Storage::disk('public')->assertMissing('contacts/delete-photo.png');
    }

    public function test_index_searches_by_name_or_email_without_showing_another_users_contacts(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->contacts()->create([
            'name' => 'Ana Maria',
            'email' => 'ana.maria@example.com',
            'phone' => '11999999999',
            'type' => 'Pessoal',
        ]);
        $user->contacts()->create([
            'name' => 'Carlos Alberto',
            'email' => 'ana.carlos@example.com',
            'phone' => '11888888888',
            'type' => 'Trabalho',
        ]);
        $otherUser->contacts()->create([
            'name' => 'Ana Estranha',
            'email' => 'ana.estranha@example.com',
            'phone' => '11777777777',
            'type' => 'Pessoal',
        ]);

        $response = $this->actingAs($user)->get(route('contacts.index', ['search' => 'Ana']));

        $response->assertOk()
            ->assertSee('Ana Maria')
            ->assertSee('Carlos Alberto')
            ->assertDontSee('Ana Estranha');
        $response->assertViewHas('search', 'Ana');
    }

    public function test_index_shows_no_results_feedback_for_an_unmatched_search(): void
    {
        $user = User::factory()->create();
        $user->contacts()->create([
            'name' => 'Ana Maria',
            'email' => 'ana.maria@example.com',
            'phone' => '11999999999',
            'type' => 'Pessoal',
        ]);

        $response = $this->actingAs($user)->get(route('contacts.index', ['search' => 'inexistente']));

        $response->assertOk()
            ->assertSee('Nenhum contato encontrado')
            ->assertSee('Não encontramos resultados para "inexistente".', false)
            ->assertDontSee('Ana Maria');
    }

    public function test_store_rejects_non_image_uploads(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('contacts.create'))->post(route('contacts.store'), [
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'type' => 'Pessoal',
            'photo' => UploadedFile::fake()->create('document.txt', 10, 'text/plain'),
        ]);

        $response->assertRedirect(route('contacts.create'));
        $response->assertSessionHasErrors('photo');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_store_rejects_photos_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('contacts.create'))->post(route('contacts.store'), [
            'name' => 'Maria Silva',
            'phone' => '11999999999',
            'type' => 'Pessoal',
            'photo' => UploadedFile::fake()->image('large-photo.png')->size(2049),
        ]);

        $response->assertRedirect(route('contacts.create'));
        $response->assertSessionHasErrors('photo');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_user_cannot_edit_another_users_contact(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $contact = $owner->contacts()->create([
            'name' => 'Contato privado',
            'phone' => '11999999999',
            'type' => 'Pessoal',
        ]);

        $response = $this->actingAs($otherUser)
            ->get(route('contacts.edit', $contact));

        $response->assertForbidden();
    }
}
