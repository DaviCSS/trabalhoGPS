// Teste simples da interação, sem precisar instalar um navegador.
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function iniciar(valorHora = 15, margem = 30) {
    const elementos = {};
    for (const id of ['ajudaPreco', 'custoMaterial', 'horasTrabalhadas', 'precoProduto', 'resultadoPreco', 'usarSugestaoPreco']) {
        elementos[id] = {
            value: '', validity: { valid: true }, eventos: {}, disabled: false,
            addEventListener(nome, funcao) { this.eventos[nome] = funcao; },
            focus() {}
        };
    }
    elementos.ajudaPreco.dataset = { valorHora: String(valorHora), margem: String(margem) };
    elementos.precoProduto.value = '80.00';
    const codigo = fs.readFileSync('public/js/precificacao.js', 'utf8');
    vm.runInNewContext(codigo, { document: { getElementById: id => elementos[id] } });
    return elementos;
}

test('campos opcionais vazios não modificam o preço', () => {
    const e = iniciar();
    assert.equal(e.usarSugestaoPreco.disabled, true);
    assert.equal(e.precoProduto.value, '80.00');
});

test('sugestão só é aplicada por clique e o preço permanece editável', () => {
    const e = iniciar();
    e.custoMaterial.value = '25';
    e.horasTrabalhadas.value = '3';
    e.horasTrabalhadas.eventos.input();
    assert.equal(e.precoProduto.value, '80.00');
    assert.equal(e.usarSugestaoPreco.disabled, false);
    e.usarSugestaoPreco.eventos.click();
    assert.equal(e.precoProduto.value, '100.00');
    e.precoProduto.value = '90.00';
    e.custoMaterial.eventos.input();
    assert.equal(e.precoProduto.value, '90.00');
});

test('preferências personalizadas são respeitadas', () => {
    const e = iniciar(20, 20);
    e.custoMaterial.value = '20';
    e.horasTrabalhadas.value = '3';
    e.horasTrabalhadas.eventos.input();
    e.usarSugestaoPreco.eventos.click();
    assert.equal(e.precoProduto.value, '100.00');
});

test('valor inválido desabilita a sugestão', () => {
    const e = iniciar();
    e.custoMaterial.value = '-5';
    e.custoMaterial.validity.valid = false;
    e.horasTrabalhadas.value = '3';
    e.horasTrabalhadas.eventos.input();
    assert.equal(e.usarSugestaoPreco.disabled, true);
});
