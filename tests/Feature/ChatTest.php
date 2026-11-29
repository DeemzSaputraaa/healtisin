<?php

namespace Tests\Feature;

use App\Models\ChatHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi untuk area chat.
 *
 * Latar belakang: route wildcard /chat/{id} pernah dideklarasikan sebelum
 * route statis /chat/histories sehingga "histories" tertangkap sebagai {id}.
 * Selain itu controller me-render partial yang belum ada. Test ini menjaga
 * kedua masalah tersebut tidak muncul kembali.
 */
class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_histories_route_is_not_captured_by_wildcard_route(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/chat/histories')
            ->assertOk();
    }

    public function test_histories_route_requires_authentication(): void
    {
        $this->get('/chat/histories')->assertRedirect('/login');
    }

    public function test_histories_partial_renders_users_chat_items(): void
    {
        $user = User::factory()->create();

        $history = ChatHistory::create([
            'user_id'          => $user->id,
            'title'            => 'Demam dan sakit kepala',
            'last_message'     => 'Terima kasih',
            'messages'         => [
                ['role' => 'user', 'content' => 'Saya demam'],
                ['role' => 'assistant', 'content' => 'Istirahat yang cukup'],
            ],
            'last_interaction' => now(),
        ]);

        $response = $this->actingAs($user)->get('/chat/histories');

        $response->assertOk()
            ->assertSee('Demam dan sakit kepala')
            ->assertSee('loadChat(' . $history->id . ')', false);
    }

    public function test_histories_partial_shows_empty_state_when_user_has_no_chats(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/chat/histories')
            ->assertOk()
            ->assertSee('Belum ada riwayat chat.');
    }

    public function test_histories_partial_does_not_leak_other_users_chats(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        ChatHistory::create([
            'user_id'          => $other->id,
            'title'            => 'Chat rahasia milik user lain',
            'last_message'     => '-',
            'messages'         => [],
            'last_interaction' => now(),
        ]);

        $this->actingAs($owner)
            ->get('/chat/histories')
            ->assertOk()
            ->assertDontSee('Chat rahasia milik user lain');
    }

    public function test_show_route_only_accepts_numeric_ids(): void
    {
        $user = User::factory()->create();

        // Non-numerik harus 404 karena dibatasi ->whereNumber('id')
        $this->actingAs($user)
            ->get('/chat/bukan-angka')
            ->assertNotFound();
    }
}
