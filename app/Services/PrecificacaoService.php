<?php

declare(strict_types=1);

namespace App\Services;

class PrecificacaoService
{
    public const VALOR_HORA_PADRAO = 15.00;
    public const MARGEM_PADRAO = 30.00;

    // Vazio é permitido somente nos campos opcionais.
    public function validarNumero($valor, string $campo, float $maximo, bool $opcional = false): ?float
    {
        if ($opcional && ($valor === null || $valor === '')) {
            return null;
        }

        if (!is_scalar($valor) || !is_numeric($valor) || !is_finite((float) $valor)
            || (float) $valor < 0 || (float) $valor > $maximo) {
            throw new \RuntimeException('Confira o campo ' . $campo . '. Informe um valor entre 0 e ' . $maximo . '.');
        }

        return round((float) $valor, 2);
    }

    // Margem é a porcentagem do preço de venda que sobra após o custo.
    public function calcular(float $material, float $horas, float $valorHora, float $margem): array
    {
        if ($material < 0 || $horas < 0 || $valorHora < 0 || $margem < 0 || $margem >= 100) {
            throw new \RuntimeException('Confira os valores de custo e margem.');
        }

        $custo = round($material + $horas * $valorHora, 2);
        $sugestao = round($custo / (1 - $margem / 100), 2);

        return ['custo' => $custo, 'sugestao' => $sugestao];
    }
}
