<?php

namespace Tests\Feature;

use App\Models\CapsuleMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BirthdayCapsuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_birthday_page_renders_only_public_messages_in_latest_order(): void
    {
        $older = CapsuleMessage::create([
            'sender_name' => 'Alya',
            'relation' => 'Teman SD',
            'message' => 'Selamat ulang tahun ke-20!',
            'is_time_locked' => false,
        ]);
        $older->forceFill(['created_at' => now()->subHour()])->save();

        $newer = CapsuleMessage::create([
            'sender_name' => 'Bima',
            'relation' => 'Teman Kuliah',
            'message' => 'Semoga sukses selalu di kepala dua!',
            'is_time_locked' => false,
        ]);

        CapsuleMessage::create([
            'sender_name' => 'Citra',
            'relation' => 'Bestie SMA',
            'message' => 'Pesan rahasia untuk tahun depan.',
            'is_time_locked' => true,
        ]);

        $response = $this->get(route('birthday.index'));

        $response->assertOk();
        $response->assertViewIs('birthday');
        $response->assertSeeInOrder(['Bima', 'Alya']);
        $response->assertDontSee('Pesan rahasia untuk tahun depan.');
    }

    public function test_ajax_store_saves_public_message_and_returns_201(): void
    {
        $response = $this->postJson(route('birthday.store'), [
            'sender_name' => 'Dina',
            'relation' => 'Sepupu',
            'message' => 'Happy 20th birthday! Sehat selalu.',
            'is_time_locked' => false,
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.sender_name', 'Dina')
            ->assertJsonPath('data.is_time_locked', false);

        $this->assertDatabaseHas('capsule_messages', [
            'sender_name' => 'Dina',
            'relation' => 'Sepupu',
            'is_time_locked' => false,
        ]);
    }

    public function test_ajax_store_saves_time_locked_message_and_hides_from_public_wall(): void
    {
        $response = $this->postJson(route('birthday.store'), [
            'sender_name' => 'Eka',
            'relation' => null,
            'message' => 'Buka ini pas ultah ke-21 ya!',
            'is_time_locked' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.is_time_locked', true);

        $this->assertDatabaseHas('capsule_messages', [
            'sender_name' => 'Eka',
            'is_time_locked' => true,
        ]);

        $this->get(route('birthday.index'))
            ->assertOk()
            ->assertDontSee('Buka ini pas ultah ke-21 ya!');
    }

    public function test_non_ajax_store_redirects_back_with_success_flash(): void
    {
        $response = $this->post(route('birthday.store'), [
            'sender_name' => 'Farah',
            'relation' => 'Tetangga',
            'message' => 'Barakallahu fi umrik!',
        ]);

        $response->assertRedirect(route('birthday.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('capsule_messages', [
            'sender_name' => 'Farah',
            'is_time_locked' => false,
        ]);
    }

    public function test_store_validates_required_and_max_length_fields(): void
    {
        $response = $this->postJson(route('birthday.store'), [
            'sender_name' => '',
            'relation' => str_repeat('a', 51),
            'message' => str_repeat('b', 1001),
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['sender_name', 'relation', 'message']);
    }
}
