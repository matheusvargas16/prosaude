<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Plano;
use App\Models\Apolice;

class ApoliceIntegrationTest extends TestCase
{
    use RefreshDatabase; 

    /** @test */
    public function criar_apolice_com_usuario_e_plano()
    {
        
        $usuario = User::create([
            'name' => 'Teste',
            'email' => 'teste@example.com',
            'password' => bcrypt('123456'),
            'cpf' => '12345678900',
            'datanascimento' => '2000-01-01',
            'endereco' => 'Rua Teste, 123',
            'telefone' => '51999999999'
        ]);

        
        $plano = Plano::create([
            'nome' => 'Plano Teste',
            'tipo' => 'Basic',
            'cobertura' => 'Hospitalar e Odontológico',
            'faixaetaria' => '18-65 anos',
            'preco' => 150
        ]);

        
        $apolice = Apolice::create([
            'usuario_id' => $usuario->id,
            'plano_id' => $plano->id,
            'preco' => 150,
            'status' => 'ativa', // <- aspas obrigatórias!
            'datainicio' => '2025-09-10',
            'datafim' => '2026-09-10',
            'endereco' => 'Rua Teste, 123',
            'cidade' => 'Cidade Teste'
        ]);

        
        $this->assertDatabaseHas('apolices', [
            'id' => $apolice->id,
            'usuario_id' => $usuario->id,
            'plano_id' => $plano->id,
            'status' => 'ativa'
        ]);
    }
}
