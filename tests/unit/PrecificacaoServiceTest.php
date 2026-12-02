<?php

namespace Tests\Unit;

use App\Services\PrecificacaoService;
use PHPUnit\Framework\TestCase;

class PrecificacaoServiceTest extends TestCase
{
    public function testCalculaCustoEPrecoSugerido(): void
    {
        $resultado = (new PrecificacaoService())->calcular(25, 3, 15, 30);
        $this->assertSame(70.0, $resultado['custo']);
        $this->assertSame(100.0, $resultado['sugestao']);
    }

    public function testAceitaCamposOpcionaisVazios(): void
    {
        $servico = new PrecificacaoService();
        $this->assertNull($servico->validarNumero('', 'material', 1000, true));
        $this->assertSame(0.0, $servico->validarNumero('0', 'material', 1000, true));
    }

    public function testRejeitaMargemDeCemPorCento(): void
    {
        $this->expectException(\RuntimeException::class);
        (new PrecificacaoService())->calcular(25, 3, 15, 100);
    }

    public function testRejeitaCustoNegativo(): void
    {
        $this->expectException(\RuntimeException::class);
        (new PrecificacaoService())->validarNumero('-1', 'material', 1000, true);
    }
}
