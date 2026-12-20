<?php

namespace Tests\Feature;

use App\Models\Mushroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndMushroomManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_guest_account_and_login_logout_work(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'Guest User',
            'email' => 'guest@example.test',
            'password' => 'mushroom-password',
            'password_confirmation' => 'mushroom-password',
            'role' => 'admin',
        ])->assertRedirect(route('mushrooms.index'))
            ->assertSessionHas('success');

        $user = User::where('email', 'guest@example.test')->firstOrFail();
        $this->assertSame('guest', $user->role);
        $this->assertTrue(Hash::check('mushroom-password', $user->password));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('mushrooms.index'));
        $this->assertGuest();

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'mushroom-password',
        ])->assertRedirect(route('mushrooms.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_can_read_and_play_but_cannot_manage_mushrooms(): void
    {
        $mushroom = $this->createMushroom();

        $this->get(route('mushrooms.index'))->assertOk();
        $this->get(route('mushrooms.info', $mushroom->id))->assertOk();
        $this->get(route('mushroomdle.index'))->assertOk();
        $this->get(route('mushrooms.createform'))->assertRedirect(route('login'));

        $this->actingAs($this->createUser())
            ->get(route('mushrooms.createform'))
            ->assertRedirect(route('mushrooms.index'))
            ->assertSessionHas('status');

        $this->get(route('mushrooms.edit', $mushroom))->assertRedirect(route('mushrooms.index'));
        $this->post(route('mushrooms.store'), array_merge($this->validMushroomData(), [
            'name' => 'Unauthorized Mushroom',
        ]))
            ->assertRedirect(route('mushrooms.index'));
        $this->assertDatabaseMissing('mushrooms', ['name' => 'Unauthorized Mushroom']);
    }

    public function test_admin_can_create_update_and_delete_mushrooms_with_flash_messages(): void
    {
        $admin = $this->createUser();
        $admin->role = 'admin';
        $admin->save();
        $data = $this->validMushroomData();

        $createResponse = $this->actingAs($admin)
            ->post(route('mushrooms.store'), $data)
            ->assertSessionHas('success', 'Mushroom created successfully.');

        $mushroom = Mushroom::where('name', 'Admin Created Mushroom')->firstOrFail();
        $createResponse->assertRedirect(route('mushrooms.info', $mushroom->id));
        $this->put(route('mushrooms.update', $mushroom), array_merge($data, [
            'name' => 'Updated Mushroom',
        ]))->assertRedirect(route('mushrooms.info', $mushroom->id))
            ->assertSessionHas('success', 'Mushroom updated successfully.');

        $mushroom->refresh();
        $this->delete(route('mushrooms.destroy', $mushroom))
            ->assertRedirect(route('mushrooms.index'))
            ->assertSessionHas('success', 'Mushroom deleted successfully.');

        $this->assertSoftDeleted($mushroom);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => uniqid('user', true).'@example.test',
            'password' => 'mushroom-password',
        ]);
    }

    private function createMushroom(): Mushroom
    {
        return Mushroom::create(array_merge($this->validMushroomData(), [
            'book_name' => 'Test Mushroom',
            'poisonous' => 'n',
            'enrichable' => false,
        ]));
    }

    private function validMushroomData(): array
    {
        return [
            'name' => 'Admin Created Mushroom',
            'image_link' => 'https://example.test/mushroom.jpg',
            'wikipedia_link' => 'https://example.test/mushroom',
            'genus_name' => 'Test',
            'specific_name' => 'mushroom',
            'edibility' => 'e',
            'edibility_notes' => 'Safe to eat.',
            'has_bruises' => '0',
            'season' => ['a'],
            'habitat' => ['d'],
            'spore_print' => ['w'],
        ];
    }
}
