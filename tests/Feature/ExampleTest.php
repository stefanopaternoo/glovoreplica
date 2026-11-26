<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_renders_delivery_demo(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Delivery Demo')
            ->assertSee('Registrati');
    }

    public function test_profile_and_checkout_redirect_guests_to_login(): void
    {
        $this->get(route('profile'))
            ->assertRedirect(route('login', ['redirect' => 'profile']));

        $this->get(route('checkout'))
            ->assertRedirect(route('login', ['redirect' => 'checkout']));
    }
}
