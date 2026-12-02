// Sugestão opcional: nunca altera o preço sem a ação da artesã.
const ajudaPreco = document.getElementById('ajudaPreco');
if (ajudaPreco) {
    const material = document.getElementById('custoMaterial');
    const horas = document.getElementById('horasTrabalhadas');
    const preco = document.getElementById('precoProduto');
    const resultado = document.getElementById('resultadoPreco');
    const botao = document.getElementById('usarSugestaoPreco');
    const valorHora = Number(ajudaPreco.dataset.valorHora);
    const margem = Number(ajudaPreco.dataset.margem);
    const moeda = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
    let sugestao = 0;

    function calcularSugestao() {
        sugestao = 0;
        botao.disabled = true;
        if (material.value === '' || horas.value === '' || !material.validity.valid || !horas.validity.valid) {
            resultado.textContent = 'Preencha os dois campos com valores válidos para ver uma sugestão.';
            return;
        }

        const custo = Math.round((Number(material.value) + Number(horas.value) * valorHora) * 100) / 100;
        sugestao = Math.round(custo / (1 - margem / 100) * 100) / 100;
        if (!Number.isFinite(sugestao) || sugestao <= 0 || sugestao > 99999999.99) {
            resultado.textContent = 'Custo da peça: ' + moeda.format(custo) + '. Informe um preço de venda válido.';
            return;
        }
        resultado.textContent = 'Custo da peça: ' + moeda.format(custo) + ' | Sugestão de preço: ' + moeda.format(sugestao) + ' (margem de ' + margem.toLocaleString('pt-BR') + '%).';
        botao.disabled = false;
    }

    // Reabre a ajuda caso um valor opcional inválido impeça o envio do formulário.
    material.addEventListener('invalid', () => { ajudaPreco.open = true; });
    horas.addEventListener('invalid', () => { ajudaPreco.open = true; });
    material.addEventListener('input', calcularSugestao);
    horas.addEventListener('input', calcularSugestao);
    botao.addEventListener('click', function () {
        if (!botao.disabled) {
            preco.value = sugestao.toFixed(2);
            preco.focus();
        }
    });
    calcularSugestao();
}
