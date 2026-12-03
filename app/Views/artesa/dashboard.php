<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Seu painel no Crochettei — veja seus pedidos e adicione novos produtos com facilidade.">
	<title>Crochettei — Meu Ateliê</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">

<link rel="stylesheet" href="<?= base_url('css/stylesheet.css') ?>">
	<link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/acessibilidade.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/mobile.css') ?>?v=1" media="(max-width: 767px)">
</head>

<body class="paginaDashboard modulo-inclusivo">

<header class="navBar">
		<div class="logo">
			<h1>Crochettei</h1>
		</div>
		<div class="botLog">
			<button onclick="window.location.href='<?= base_url('logout') ?>'" id="btnHeaderSair" aria-label="Sair da conta">
				<span class="material-symbols-outlined align-middle" style="font-size:1em; margin-right:0.3em;">logout</span>
				Sair
			</button>
		</div>
	</header>

<?php if (session()->getFlashdata('sucesso')): ?>
<div class="alert alert-success m-3" role="alert"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('erro')): ?>
<div class="alert alert-danger m-3" role="alert"><?= esc(session()->getFlashdata('erro')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('aviso')): ?>
<div class="alert alert-warning m-3" role="alert"><?= esc(session()->getFlashdata('aviso')) ?></div>
<?php endif; ?>

<div class="dashboardHeader">
		<h2>Olá, <?= esc($usuario->nome ?? 'Artesã') ?>!</h2>
		<p>Bem-vinda ao seu ateliê digital.</p>
	</div>

<div class="container mt-4 mb-0 px-3 px-md-4">
		<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
			<div class="col">
				<div class="card border-0 shadow-sm rounded-4 text-center p-3">
					<div class="fs-4 fw-bold text-vinho"><?= (int)($totalProdutos ?? 0) ?></div>
					<div class="text-fendi small">Produtos Ativos</div>
				</div>
			</div>
			<div class="col">
				<div class="card border-0 shadow-sm rounded-4 text-center p-3">
					<div class="fs-4 fw-bold text-vinho"><?= (int)($totalPedidos ?? 0) ?></div>
					<div class="text-fendi small">Vendas Registradas</div>
				</div>
			</div>
			<div class="col">
				<div class="card border-0 shadow-sm rounded-4 text-center p-3">
					<div class="fs-4 fw-bold text-vinho">R$ <?= number_format($totalFaturado ?? 0, 2, ',', '.') ?></div>
					<div class="text-fendi small">Total Recebido</div>
				</div>
			</div>
			<div class="col">
				<div class="card border-0 shadow-sm rounded-4 text-center p-3">
					<div class="fs-4 fw-bold text-vinho"><?= (int)($pedidosPendentes ?? 0) ?></div>
					<div class="text-fendi small">Pedidos Pendentes</div>
				</div>
			</div>
		</div>
	</div>


    <div class="container mt-3 px-3 px-md-4">
        <details class="painelRecolhivel" id="resumoMes">
            <summary class="painelRecolhivelCabecalho">
                <span class="material-symbols-outlined painelRecolhivelIcone" aria-hidden="true">payments</span>
                <span class="painelRecolhivelTitulo">Meu resumo do mês</span>
                <span class="material-symbols-outlined painelRecolhivelSeta" aria-hidden="true">expand_more</span>
            </summary>
            <div class="painelRecolhivelConteudo">
            <p class="mb-1">Vendas recebidas: <strong><?= (int) ($vendasMes ?? 0) ?></strong></p>
            <p class="fs-4 fw-bold text-vinho mb-2">R$ <?= number_format($faturamentoMes ?? 0, 2, ',', '.') ?></p>
            <div class="border-top pt-3 mt-3">
                <h4 class="fs-5 fw-bold">Recebido hoje</h4>
                <p class="fs-4 fw-bold text-vinho mb-1">R$ <?= number_format($recebidoHoje ?? 0, 2, ',', '.') ?></p>
                <p><?= (int) ($vendasHoje ?? 0) ?> venda(s) recebida(s)</p>
            </div>
            <button type="button" id="ouvirResumo" class="btn btn-lg btnPreco mb-3"
                data-texto="<?= esc('Você recebeu hoje ' . number_format($recebidoHoje ?? 0, 2, ',', '.') . ' reais. Neste mês, recebeu ' . number_format($faturamentoMes ?? 0, 2, ',', '.') . ' reais. No total, recebeu ' . number_format($totalFaturado ?? 0, 2, ',', '.') . ' reais.', 'attr') ?>">
                <span class="material-symbols-outlined align-middle" aria-hidden="true">volume_up</span> Ouvir meu resumo
            </button>
            <p id="avisoAudio" role="status" hidden>O áudio não está disponível neste navegador.</p>
            <noscript><p>O áudio precisa do JavaScript. Os valores continuam disponíveis acima.</p></noscript>
            <div><a href="<?= base_url('artesa/relatorio') ?>" class="fw-bold text-vinho">Ver histórico e relatórios</a></div>
            <details class="ajudaPreco mt-3">
                <summary>Ver minhas vendas por mês</summary>
                <div class="p-3">
                    <p>Quanto você recebeu em cada um dos últimos seis meses.</p>
                    <?php $maior = max(1, ...array_column($graficoVendas, 'valor')); ?>
                    <?php foreach ($graficoVendas as $item): ?>
                        <div class="mb-3">
                            <div class="d-flex flex-wrap justify-content-between gap-1">
                                <strong><?= esc($item['mes']) ?></strong>
                                <span>R$ <?= number_format($item['valor'], 2, ',', '.') ?></span>
                            </div>
                            <div class="barraVendas" aria-hidden="true">
                                <div style="width: <?= (float) min(100, max(0, $item['valor'] / $maior * 100)) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </details>
            <script src="<?= base_url('js/ouvirResumo.js') ?>" defer></script>
            </div>
        </details>

        <details class="painelRecolhivel" id="registrarVenda">
            <summary class="painelRecolhivelCabecalho">
                <span class="material-symbols-outlined painelRecolhivelIcone" aria-hidden="true">add_circle</span>
                <span class="painelRecolhivelTitulo">Registrar venda realizada</span>
                <span class="material-symbols-outlined painelRecolhivelSeta" aria-hidden="true">expand_more</span>
            </summary>
            <div class="painelRecolhivelConteudo">
            <p class="text-fendi">Vendeu uma peça fora do site? Registre aqui em dois campos.</p>
            <form action="<?= base_url('artesa/vendas/criar') ?>" method="post" class="row g-3 align-items-end">
                <?= csrf_field() ?>
                <div class="col-12 col-md-6">
                    <label for="produtoVenda" class="form-label fw-bold">Nome da peça</label>
                    <input id="produtoVenda" type="text" class="form-control form-control-lg" name="produto"
                        maxlength="255" placeholder="Ex.: Bolsa de crochê" required>
                </div>
                <div class="col-12 col-md-3">
                    <label for="valorVenda" class="form-label fw-bold">Valor recebido (R$)</label>
                    <input id="valorVenda" type="number" step="0.01" min="0.01" max="99999999.99"
                        class="form-control form-control-lg" name="valor" placeholder="0,00" required>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-lg w-100 text-white" style="background:#8C2C36;">
                        Salvar venda
                    </button>
                </div>
            </form>
            </div>
        </details>

        <?php
        $metaVendas = 10;
        $progresso = min(100, ($totalPedidos / $metaVendas) * 100);
        $atingiuMeta = $totalPedidos >= $metaVendas;
        ?>
        <details class="painelRecolhivel <?= $atingiuMeta ? 'painelMetaAtingida' : '' ?>" id="termometroSucesso">
            <summary class="painelRecolhivelCabecalho">
                <span class="material-symbols-outlined painelRecolhivelIcone" aria-hidden="true">local_fire_department</span>
                <span class="painelRecolhivelTitulo">
                    Termômetro de Sucesso
                    <?php if ($atingiuMeta): ?>
                        <span class="painelMetaAviso">
                            <span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>
                            Parabéns! Meta atingida
                        </span>
                    <?php endif; ?>
                </span>
                <span class="material-symbols-outlined painelRecolhivelSeta" aria-hidden="true">expand_more</span>
            </summary>
            <div class="painelRecolhivelConteudo">
			<p class="text-fendi small mb-2">Acompanhe seu crescimento! Nossa primeira meta é de <?= $metaVendas ?> vendas recebidas.</p>
			
			<div class="progress" style="height: 25px; border-radius: 20px; background-color: #f1ede1;">
				<div class="progress-bar" role="progressbar" style="width: <?= $progresso ?>%; background-color: #8C2C36; font-weight: bold;" aria-valuenow="<?= $progresso ?>" aria-valuemin="0" aria-valuemax="100">
					<?= $totalPedidos ?> / <?= $metaVendas ?> vendas
				</div>
			</div>
			
			<?php if ($atingiuMeta): ?>
			<div class="alert mt-3 mb-0 d-flex align-items-center gap-2" role="alert" style="border-radius: 15px; background-color: #fff3cd; border: 1px solid #ffe69c; color: #664d03;">
				<span class="material-symbols-outlined" style="font-size: 2.2em; color: #ffc107;">workspace_premium</span>
				<div style="font-size: 0.9em;">
                    <strong>Parabéns pelas suas vendas!</strong><br>
                    Se quiser formalizar seu negócio como MEI, estes são os primeiros passos:
                    <ol class="mb-2 mt-2 ps-3">
                        <li>Verifique se sua atividade pode ser MEI.</li>
                        <li>Confira os requisitos e o limite de faturamento atual.</li>
                        <li>Acesse o Portal do Empreendedor para fazer o cadastro gratuito.</li>
                    </ol>
                    <a href="https://www.gov.br/empresas-e-negocios/pt-br/empreendedor" target="_blank"
                        rel="noopener noreferrer" class="fw-bold">Consultar orientações oficiais</a>
                    <p class="mb-0 mt-2 small">O número de vendas é apenas uma meta de incentivo, não uma regra legal para abrir MEI.</p>
				</div>
			</div>
			<?php endif; ?>
            </div>
        </details>
    </div>

<main class="flex-grow-1">
		<div class="areaAcoesPrincipais mt-4 px-3">

<a href="<?= base_url('artesa/pedidos') ?>"
				class="btnAcaoPrincipal btnAcaoPrincipal--primario"
				id="btnVerPedidos"
				aria-label="Ver meus pedidos">
				<div class="btnAcaoIcone">
					<span class="material-symbols-outlined">inventory_2</span>
				</div>
				<div class="btnAcaoTexto">
					<span class="btnAcaoTitulo">Ver Meus Pedidos</span>
					<span class="btnAcaoDesc">Veja o que os clientes pediram e o que está pronto para enviar.</span>
				</div>
				<span class="material-symbols-outlined btnAcaoSeta" style="color: rgba(253,251,247,0.6);">arrow_forward_ios</span>
			</a>

<a href="<?= base_url('artesa/produtos/criar') ?>"
				class="btnAcaoPrincipal"
				id="btnVenderProduto"
				aria-label="Cadastrar um novo produto para vender">
				<div class="btnAcaoIcone">
					<span class="material-symbols-outlined">add_circle</span>
				</div>
				<div class="btnAcaoTexto">
					<span class="btnAcaoTitulo">Vender um Novo Produto</span>
					<span class="btnAcaoDesc">Cadastre uma nova peça para aparecer no seu catálogo.</span>
				</div>
				<span class="material-symbols-outlined btnAcaoSeta">arrow_forward_ios</span>
			</a>

<a href="<?= base_url('artesa/produtos') ?>"
				class="btnAcaoPrincipal"
				id="btnMeusProdutos"
				aria-label="Ver meus produtos">
				<div class="btnAcaoIcone">
					<span class="material-symbols-outlined">storefront</span>
				</div>
				<div class="btnAcaoTexto">
					<span class="btnAcaoTitulo">Meus Produtos</span>
					<span class="btnAcaoDesc">Gerencie seu catálogo de peças.</span>
				</div>
				<span class="material-symbols-outlined btnAcaoSeta">arrow_forward_ios</span>
			</a>

        <?php if ($linkSuporte): ?>
        <a href="<?= esc($linkSuporte, 'attr') ?>" target="_blank" rel="noopener noreferrer"
            class="btnAcaoPrincipal" id="btnSuporteWhatsApp"
            aria-label="Falar com o suporte do Crochettei no WhatsApp">
            <div class="btnAcaoIcone" style="background-color:#e8f9f0;color:#177b41;">
                <span class="material-symbols-outlined">support_agent</span>
            </div>
            <div class="btnAcaoTexto">
                <span class="btnAcaoTitulo">Preciso de Ajuda</span>
                <span class="btnAcaoDesc">Fale com o suporte no WhatsApp com uma mensagem pronta.</span>
            </div>
            <span class="material-symbols-outlined btnAcaoSeta">arrow_forward_ios</span>
        </a>
        <?php else: ?>
        <a href="<?= base_url('artesa/apoio') ?>#suporte-whatsapp" class="btnAcaoPrincipal"
            id="btnSuporteWhatsApp" aria-label="Consultar o suporte">
            <div class="btnAcaoIcone">
                <span class="material-symbols-outlined">support_agent</span>
            </div>
            <div class="btnAcaoTexto">
                <span class="btnAcaoTitulo">Preciso de Ajuda</span>
                <span class="btnAcaoDesc">Veja as informações do suporte.</span>
            </div>
            <span class="material-symbols-outlined btnAcaoSeta">arrow_forward_ios</span>
        </a>
        <?php endif; ?>

		</div>

		<div class="linkIrCompras" role="navigation" aria-label="Acessar painel de cliente">
			<a href="<?= base_url('cliente/dashboard') ?>"
				class="btnIrCompras"
				id="btnIrParaVitrine"
				aria-label="Acessar painel de cliente">
				<span class="material-symbols-outlined btnIrComprasIcone">person</span>
				<span class="btnIrComprasTexto">Visão Cliente<small>Acessar painel de compras e catálogo</small></span>
			</a>
		</div>

	</main>

<footer class="rodapeAjudante">
		<a href="<?= base_url('artesa/apoio') ?>" id="linkAcessoAjudante" class="linkAjudanteCard" aria-label="Acessar informações avançadas">
			<span class="material-symbols-outlined linkAjudanteCardIcone">settings</span>
			<span class="linkAjudanteCardTexto">
				Informações Avançadas
				<small>Relatórios, preços e configurações da conta</small>
			</span>
			<span class="material-symbols-outlined" style="color:#b5a89e; font-size:1.1em;">chevron_right</span>
		</a>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous"></script>
</body>

</html>
