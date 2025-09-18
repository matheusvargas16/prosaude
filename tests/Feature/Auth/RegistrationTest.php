<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function new_users_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'cpf' => '12345678900', 
            'datanascimento' => '2000-01-01', 
            'endereco' => 'Rua Teste, 123', 
            'telefone' => '999999999', 
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        
        $response->assertRedirect(route('dashboard'));

        
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);

    
        $this->assertAuthenticated();
    }
}
