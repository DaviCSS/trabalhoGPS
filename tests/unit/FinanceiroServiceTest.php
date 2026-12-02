<?php

namespace Tests\Unit;

use App\Services\FinanceiroService;
use PHPUnit\Framework\TestCase;

class FinanceiroServiceTest extends TestCase
{
    public function testResumoMensalIgnoraPendentesEPreencheMesesSemVendas(): void
    {
        $mes = new \DateTimeImmutable('first day of this month', new \DateTimeZone('America/Sao_Paulo'));
        $registros = [
            ['data' => $mes->format('Y-m-d'), 'recebido' => true, 'valor' => 40.0],
            ['data' => $mes->format('Y-m-d'), 'recebido' => false, 'valor' => 200.0],
            ['data' => $mes->modify('-1 month')->format('Y-m-d'), 'recebido' => true, 'valor' => 60.0],
        ];
        $resultado = (new FinanceiroService())->resumoMensal($registros);

        $this->assertCount(6, $resultado);
        $this->assertSame(0.0, $resultado[0]['valor']);
        $this->assertSame(60.0, $resultado[4]['valor']);
        $this->assertSame(40.0, $resultado[5]['valor']);
    }
}
