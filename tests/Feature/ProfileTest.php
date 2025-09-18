<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

beforeEach(function () {
    // Cria um usuário para todos os testes
    $this->user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
        'cpf' => '12345678900',
        'datanascimento' => '2000-01-01',
        'endereco' => 'Rua Teste, 123',
        'telefone' => '999999999',
    ]);

    $this->actingAs($this->user);
});

test('profile page is displayed', function () {
    $response = $this->get('/profile');

    $response->assertOk();
    $response->assertSee('Test User'); // Opcional: checa se o nome aparece
});

test('profile information can be updated', function () {
    $response = $this->patch('/profile', [
        'name' => 'Updated User',
        'email' => 'updated@example.com',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect('/profile');

    $this->user->refresh();

    $this->assertSame('Updated User', $this->user->name);
    $this->assertSame('updated@example.com', $this->user->email);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    // Marca e-mail como verificado
    $this->user->email_verified_at = now();
    $this->user->save();

    $response = $this->patch('/profile', [
        'name' => 'Test User Updated',
        'email' => $this->user->email,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect('/profile');

    $this->assertNotNull($this->user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $response = $this->delete('/profile', [
        'password' => 'password',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull(User::find($this->user->id));
});

test('correct password must be provided to delete account', function () {
    $response = $this->from('/profile')->delete('/profile', [
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('userDeletion', 'password');
    $response->assertRedirect('/profile');

    $this->assertNotNull(User::find($this->user->id));
});
