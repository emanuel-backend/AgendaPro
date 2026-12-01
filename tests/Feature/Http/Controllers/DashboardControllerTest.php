<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_only_the_authenticated_users_contact_statistics(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['active' => true])->save();
        $otherUser = User::factory()->create();
        $otherUser->forceFill(['active' => true])->save();
        $user->contacts()->createMany([
            ['name' => 'Personal One', 'phone' => '1111111111', 'type' => 'Pessoal'],
            ['name' => 'Personal Two', 'phone' => '2222222222', 'type' => 'Pessoal'],
            ['name' => 'Work Contact', 'phone' => '3333333333', 'type' => 'Trabalho'],
            ['name' => 'Other Contact', 'phone' => '4444444444', 'type' => 'Outros'],
        ]);
        $otherUser->contacts()->create([
            'name' => 'Foreign Contact',
            'phone' => '5555555555',
            'type' => 'Pessoal',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('stats', [
                'total_contacts' => 4,
                'pessoal' => 2,
                'trabalho' => 1,
                'outros' => 1,
            ])
            ->assertSee('Resumo da sua Agenda')
            ->assertDontSee('Administração do Sistema');
    }

    public function test_admin_dashboard_displays_system_user_statistics(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'active' => true])->save();
        $activeUser = User::factory()->create();
        $activeUser->forceFill(['active' => true])->save();
        User::factory()->create(['active' => false]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('stats', [
                'total_contacts' => 0,
                'pessoal' => 0,
                'trabalho' => 0,
                'outros' => 0,
                'total_users' => 3,
                'active_users' => 2,
                'pending_users' => 1,
            ])
            ->assertSee('Administração do Sistema')
            ->assertSee('Usuários Ativos')
            ->assertSee('Aguardando Ativação');
    }
}
