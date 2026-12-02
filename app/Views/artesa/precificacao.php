<?php
$material = old('custo_material', $produto->custo_material ?? '', false);
$horas = old('horas_trabalhadas', $produto->horas_trabalhadas ?? '', false);
$valorHora = (float) ($artesao->valor_hora ?? \App\Services\PrecificacaoService::VALOR_HORA_PADRAO);
$margem = (float) ($artesao->margem_lucro ?? \App\Services\PrecificacaoService::MARGEM_PADRAO);
?>
<details class="ajudaPreco mb-4 border rounded-3" id="ajudaPreco"
    data-valor-hora="<?= esc((string) $valorHora, 'attr') ?>"
    data-margem="<?= esc((string) $margem, 'attr') ?>"
    <?= ((is_scalar($material) && (string) $material !== '') || (is_scalar($horas) && (string) $horas !== '')) ? 'open' : '' ?>>
    <summary class="p-3 fw-bold">Preciso de ajuda para escolher o preço (opcional)</summary>
    <div class="p-3">
        <p>Conte quanto gastou e quanto tempo levou para fazer uma peça.</p>
        <label class="labelGigante" for="custoMaterial">Quanto gastou com os materiais? (R$)</label>
        <input type="number" id="custoMaterial" name="custo_material" class="inputGigante mb-3"
            min="0" max="99999999.99" step="0.01" inputmode="decimal"
            placeholder="Ex.: 25,00" value="<?= esc(is_scalar($material) ? (string) $material : '', 'attr') ?>">
        <label class="labelGigante" for="horasTrabalhadas">Quantas horas levou para fazer a peça?</label>
        <input type="number" id="horasTrabalhadas" name="horas_trabalhadas" class="inputGigante mb-3"
            min="0" max="999999.99" step="0.01" inputmode="decimal"
            placeholder="Ex.: 3" value="<?= esc(is_scalar($horas) ? (string) $horas : '', 'attr') ?>">
        <p class="mb-2">Se levou meia hora, digite 0,5. Se não souber os valores, pode continuar sem preencher.</p>
        <div id="resultadoPreco" class="resumoPreco p-3 rounded-3 bg-light" role="status" aria-live="polite">
            Preencha os dois campos para ver uma sugestão.
        </div>
        <button type="button" id="usarSugestaoPreco" class="btn btn-lg btnPreco w-100 mt-3" style="background:#8c2c36;color:#fff" disabled>
            Usar preço sugerido
        </button>
        <p class="mb-0 mt-2">Você pode mudar o preço depois de usar a sugestão.</p>
        <noscript><p>A sugestão precisa do JavaScript. Você ainda pode informar o preço manualmente.</p></noscript>
    </div>
</details>
<script src="<?= base_url('js/precificacao.js') ?>" defer></script>
