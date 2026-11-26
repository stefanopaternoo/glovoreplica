<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->string('email', 100)->unique();
            $table->string('nome', 50);
            $table->string('cognome', 50);
        });

        Schema::create('favorites', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('store_title', 100);
            $table->string('store_image', 255);
            $table->string('store_tag', 100);
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('customer_name', 100);
            $table->string('delivery_address', 255);
            $table->decimal('total_eur', 10, 2);
            $table->string('currency', 10);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function test_registration_stores_legacy_user_fields_and_signs_in(): void
    {
        $response = $this->post(route('signup.store'), [
            'nome' => 'Ada',
            'cognome' => 'Lovelace',
            'username' => 'ada_1',
            'email' => 'ADA@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
        ]);

        $response->assertRedirect(route('profile'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'ada_1',
            'email' => 'ada@example.com',
            'nome' => 'Ada',
            'cognome' => 'Lovelace',
        ]);
        $this->assertTrue(Hash::check('correct-horse', User::query()->firstOrFail()->password));
    }

    public function test_login_upgrades_a_legacy_plaintext_password(): void
    {
        $user = User::create([
            'username' => 'legacy_user',
            'password' => 'legacy-password',
            'email' => 'legacy@example.com',
            'nome' => 'Legacy',
            'cognome' => 'User',
        ]);

        $response = $this->post(route('login.authenticate'), [
            'username' => 'legacy_user',
            'password' => 'legacy-password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('legacy-password', $user->fresh()->password));
    }

    public function test_favorites_are_saved_once_and_returned_in_profile_data(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user);
        $favorite = [
            'action' => 'add',
            'title' => 'Pizzeria Demo',
            'image' => 'pizza.jpg',
            'tag' => 'Pizza',
        ];

        $this->postJson(route('profile.favorites'), $favorite)->assertOk();
        $this->postJson(route('profile.favorites'), $favorite)->assertOk();

        $this->assertDatabaseCount('favorites', 1);
        $this->getJson(route('profile.data'))
            ->assertOk()
            ->assertJsonPath('user.username', 'test_user')
            ->assertJsonCount(1, 'favorites');

        $this->postJson(route('profile.favorites'), [
            'action' => 'remove',
            'title' => 'Pizzeria Demo',
        ])->assertOk();

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_checkout_records_order_for_authenticated_user(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'name' => 'Test User',
            'address' => 'Via Roma 1',
        ]);

        $response->assertRedirect(route('checkout'))
            ->assertSessionHas('orderConfirmation');
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'customer_name' => 'Test User',
            'delivery_address' => 'Via Roma 1',
            'total_eur' => 25.00,
            'currency' => 'EUR',
        ]);
    }

    private function makeUser(): User
    {
        return User::create([
            'username' => 'test_user',
            'password' => Hash::make('test-password'),
            'email' => 'test@example.com',
            'nome' => 'Test',
            'cognome' => 'User',
        ]);
    }
}
