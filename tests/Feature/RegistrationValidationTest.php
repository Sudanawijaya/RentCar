<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegistrationValidationTest extends TestCase
{
    public function test_registration_requires_name_email_and_password(): void
    {
        $this->postJson('/register', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_password_must_reach_eight_characters_and_match_confirmation(): void
    {
        foreach ([['1234567', '1234567'], ['12345678', '87654321']] as [$password, $confirmation]) {
            $this->postJson('/register', [
                'password' => $password,
                'password_confirmation' => $confirmation,
            ])->assertUnprocessable()->assertJsonValidationErrors('password');
        }

        $this->postJson('/register', [
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email')
            ->assertJsonMissingValidationErrors('password');
    }
}
