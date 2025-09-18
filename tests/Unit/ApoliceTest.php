<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Apolice;
use App\Models\User;
use App\Models\Plano;

class ApoliceTest extends TestCase
{
    public function test_apolice_relacionamentos()
    {
        
        $usuario = new User();
        $usuario->id = 1; // só para teste
        $plano = new Plano();
        $plano->id = 1; // só para teste

        
        $apolice = new Apolice([
            'usuario_id' => $usuario->id,
            'plano_id' => $plano->id,
            'preco' => 100,
            'status' => 'ativo',
            'datainicio' => now(),
            'datafim' => now()->addYear(),
            'endereco' => 'Rua X, 123',
            'cidade' => 'Cidade Y'
        ]);

        
        $this->assertEquals(1, $apolice->usuario_id);
        $this->assertEquals(1, $apolice->plano_id);
        $this->assertEquals('ativo', $apolice->status);
    }
}
