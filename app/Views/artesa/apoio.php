<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Informações avançadas e configurações da conta da artesã no Crochettei.">
	<title>Crochettei — Informações Avançadas</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">

	<link rel="stylesheet" href="<?= base_url('css/stylesheet.css') ?>">
	<link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
	<link rel="stylesheet" href="<?= base_url('css/painelAdmin.css') ?>">

	<style>
		.paginaApoioArtesa {
			background-color: #f8f6f0;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}

		.bannerApoioArtesa {
			background: linear-gradient(160deg, #2b1f1a 0%, #1a1210 100%);
			border-bottom: 4px solid #932121;
			padding: 1.8em 1.5em;
		}

		.bannerApoioContainer {
			max-width: 760px;
			margin: 0 auto;
			display: flex;
			flex-direction: column;
			gap: 1.2em;
		}

		.bannerApoioTopo {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 1em;
			flex-wrap: wrap;
		}

		.bannerApoioIdentidade {
			display: flex;
			align-items: center;
			gap: 0.8em;
		}

		.bannerApoioIcone {
			width: 48px;
			height: 48px;
			background-color: rgba(253, 251, 247, 0.1);
			border-radius: 14px;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		.bannerApoioIcone .material-symbols-outlined {
			font-size: 1.6em;
			color: #f5c8c8;
		}

		.bannerApoioTitulo h1 {
			font-family: 'Jost', sans-serif;
			font-size: 1.25em;
			color: #FDFBF7;
			margin: 0 0 0.2em;
			font-weight: 600;
		}

		.bannerApoioTitulo p {
			font-family: 'Quicksand', sans-serif;
			font-size: 0.82em;
			color: #b5a89e;
			margin: 0;
			line-height: 1.4;
		}

		.badgeContaArtesa {
			display: inline-flex;
			align-items: center;
			gap: 0.4em;
			background-color: rgba(147, 33, 33, 0.3);
			border: 1px solid rgba(147, 33, 33, 0.5);
			border-radius: 100px;
			padding: 0.35em 0.9em;
			color: #f5c8c8;
			font-family: 'Quicksand', sans-serif;
			font-size: 0.78em;
			font-weight: 700;
			white-space: nowrap;
			flex-shrink: 0;
		}

		.badgeContaArtesa .material-symbols-outlined {
			font-size: 0.9em;
		}

		.bannerApoioAviso {
			display: flex;
			align-items: flex-start;
			gap: 0.6em;
			background-color: rgba(253, 251, 247, 0.07);
			border: 1px solid rgba(253, 251, 247, 0.15);
			border-radius: 12px;
			padding: 0.7em 1em;
		}

		.bannerApoioAviso .material-symbols-outlined {
			color: #f5c8c8;
			font-size: 1em;
			flex-shrink: 0;
			margin-top: 0.1em;
		}

		.bannerApoioAviso p {
			font-family: 'Quicksand', sans-serif;
			font-size: 0.82em;
			color: #b5a89e;
			margin: 0;
			line-height: 1.5;
		}

		.areaVoltarArtesa {
			max-width: 760px;
			margin: 2em auto 0;
			padding: 0 1.2em;
			width: 100%;
		}

		.btnVoltarPainelArtesa {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.8em;
			width: 100%;
			background-color: #932121;
			color: #FDFBF7;
			border: none;
			border-radius: 20px;
			padding: 1.3em 2em;
			font-family: 'Jost', sans-serif;
			font-size: 1.1em;
			font-weight: 600;
			text-decoration: none;
			cursor: pointer;
			transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
			box-shadow: 0 8px 24px rgba(147, 33, 33, 0.2);
			min-height: 70px;
		}

		.btnVoltarPainelArtesa:hover {
			background-color: #7a1a1a;
			color: #FDFBF7;
			transform: translateY(-2px);
			box-shadow: 0 12px 32px rgba(147, 33, 33, 0.3);
		}

		.btnVoltarPainelArtesa .material-symbols-outlined {
			font-size: 1.4em;
		}

		.areaConfigArtesa {
			max-width: 760px;
			margin: 0 auto;
			padding: 1.5em 1.2em 4em;
			width: 100%;
		}

		.secaoApoioTitulo {
			font-family: 'Jost', sans-serif;
			font-size: 1em;
			font-weight: 600;
			color: #7e6f67;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			margin: 1.8em 0 0.8em;
		}

		.cardConfig {
			background-color: #ffffff;
			border: 1px solid #e2dcd5;
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 4px 12px rgba(43, 31, 26, 0.05);
			margin-bottom: 1em;
		}

		.cardConfigItem {
			display: flex;
			align-items: center;
			gap: 1em;
			padding: 1.1em 1.4em;
			border-bottom: 1px solid #f8f6f0;
			min-height: 64px;
			transition: background-color 0.15s ease;
		}

		.cardConfigItem:last-child {
			border-bottom: none;
		}

		.cardConfigItem:hover {
			background-color: #fdfbf7;
		}

		.cardConfigIcone {
			width: 42px;
			height: 42px;
			border-radius: 12px;
			background-color: #f8f6f0;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			color: #7e6f67;
		}

		.cardConfigIcone .material-symbols-outlined {
			font-size: 1.3em;
		}

		.cardConfigTexto {
			flex: 1;
		}

		.cardConfigTexto strong {
			font-family: 'Jost', sans-serif;
			font-size: 0.95em;
			color: #2b1f1a;
			display: block;
			margin-bottom: 0.15em;
		}

		.cardConfigTexto span {
			font-family: 'Quicksand', sans-serif;
			font-size: 0.82em;
			color: #7e6f67;
		}

		.cardConfigAcao {
			display: flex;
			align-items: center;
			gap: 0.5em;
			flex-shrink: 0;
		}

		.badgeEmBreve {
			background-color: #fff3cd;
			color: #856404;
			padding: 0.2em 0.7em;
			border-radius: 100px;
			font-size: 0.72em;
			font-weight: 700;
			white-space: nowrap;
		}

		.badgeAtivo {
			background-color: #d4edda;
			color: #155724;
			padding: 0.2em 0.7em;
			border-radius: 100px;
			font-size: 0.72em;
			font-weight: 700;
		}

		.linkConfigItem {
			color: #932121;
			font-size: 0.82em;
			font-weight: 700;
			text-decoration: none;
		}

		.linkConfigItem:hover {
			text-decoration: underline;
		}

		.setaConfig {
			color: #b5a89e;
			font-size: 1.1em;
		}

		@media (max-width: 576px) {
			.bannerApoioTopo {
				flex-direction: column;
			}
			.badgeContaArtesa {
				align-self: flex-start;
			}
			.btnVoltarPainelArtesa {
				font-size: 1em;
				min-height: 60px;
			}
		}
	</style>
    <link rel="stylesheet" href="<?= base_url('css/acessibilidade.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/mobile.css') ?>?v=1" media="(max-width: 767px)">
</head>

<body class="paginaApoioArtesa modulo-inclusivo">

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

	<div class="bannerApoioArtesa" role="region" aria-label="Informações avançadas da artesã">
		<div class="bannerApoioContainer">

			<div class="bannerApoioTopo">
				<div class="bannerApoioIdentidade">
					<div class="bannerApoioIcone">
						<span class="material-symbols-outlined">settings</span>
					</div>
					<div class="bannerApoioTitulo">
						<h1>Informações Avançadas</h1>
						<p>Configurações da conta de <strong style="color: #FDFBF7;"><?= esc($usuario->nome) ?></strong></p>
					</div>
				</div>

				<div class="badgeContaArtesa" role="note" aria-label="Esta área pertence à conta da artesã">
					<span class="material-symbols-outlined">person</span>
					Conta de <?= esc($usuario->nome) ?>
				</div>
			</div>

			<div class="bannerApoioAviso" role="note">
				<span class="material-symbols-outlined">info</span>
				<p>
					Aqui você encontra relatórios detalhados e configurações da sua conta.
					Se precisar, peça ajuda a alguém de confiança.
				</p>
			</div>

		</div>
	</div>

	<div class="areaVoltarArtesa" role="navigation" aria-label="Retorno ao painel principal">
		<a href="<?= base_url('artesa/dashboard') ?>"
			class="btnVoltarPainelArtesa"
			id="btnVoltarPaincipal"
			aria-label="Voltar para o painel principal da artesã <?= esc($usuario->nome) ?>">
			<span class="material-symbols-outlined">arrow_back</span>
			Voltar ao Painel Principal da Artesã
		</a>
	</div>

	<main class="areaConfigArtesa">
        <?php if (session()->getFlashdata('sucesso')): ?>
        <div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('sucesso')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('erro')): ?>
        <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('erro')) ?></div>
        <?php endif; ?>

		<h2 class="secaoApoioTitulo">Relatórios</h2>

		<div class="cardConfig">
			<div class="cardConfigItem">
				<div class="cardConfigIcone" style="background-color: #fff3cd; color: #856404;">
					<span class="material-symbols-outlined">bar_chart</span>
				</div>
				<div class="cardConfigTexto">
					<strong>Relatório de Vendas</strong>
					<span>Veja quanto a artesã vendeu neste mês e nos meses anteriores.</span>
				</div>
				<div class="cardConfigAcao">
					<a href="<?= base_url('artesa/relatorio') ?>" class="linkConfigItem" aria-label="Abrir relatório de vendas">Ver →</a>
				</div>
			</div>

			<div class="cardConfigItem">
				<div class="cardConfigIcone" style="background-color: #d4edda; color: #155724;">
					<span class="material-symbols-outlined">payments</span>
				</div>
				<div class="cardConfigTexto">
					<strong>Saldo e Repasses</strong>
					<span>Acompanhe os valores a receber e pagamentos via Pix.</span>
				</div>
				<div class="cardConfigAcao">
					<span class="badgeEmBreve">Em Breve</span>
				</div>
			</div>
		</div>

		<h2 class="secaoApoioTitulo">Configurações de Recebimento Pix</h2>

        <?php
        $pixCadastrado = !empty($artesao->chave_pix) && !empty($artesao->cidade_pix);
        $editarPix = session()->getFlashdata('editar_pix') === true;
        ?>
        <div class="cardConfig p-4">
            <h3 class="fs-5 fw-bold text-vinho">Minha chave Pix</h3>
            <p class="text-fendi">
                Cadastre a chave Pix da sua conta bancária para receber pagamentos diretamente dos clientes.
                A chave precisa estar cadastrada no aplicativo do seu banco.
            </p>

            <?php if ($pixCadastrado): ?>
            <div id="dadosPixSalvos" class="<?= $editarPix ? 'd-none' : '' ?>">
                <div class="rounded-4 p-3 mb-3" style="background-color:#f8f6f0;border:1px solid #e2dcd5;">
                    <p class="mb-3">
                        <span class="text-fendi small d-block">Chave Pix cadastrada</span>
                        <strong class="text-cafe" style="overflow-wrap:anywhere;"><?= esc($artesao->chave_pix) ?></strong>
                    </p>
                    <p class="mb-0">
                        <span class="text-fendi small d-block">Cidade</span>
                        <strong class="text-cafe"><?= esc($artesao->cidade_pix) ?></strong>
                    </p>
                </div>
                <p class="text-success fw-bold mb-3">
                    <span class="material-symbols-outlined align-middle">check_circle</span>
                    Dados salvos. Sua chave Pix está pronta para gerar novas cobranças.
                </p>
                <button type="button" class="btn btn-outline-secondary btn-lg" id="btnEditarPix"
                    aria-controls="formCadastroPix" aria-expanded="false">
                    <span class="material-symbols-outlined align-middle">edit</span>
                    Editar dados do Pix
                </button>
            </div>
            <?php endif; ?>

            <form id="formCadastroPix" class="<?= $pixCadastrado && !$editarPix ? 'd-none' : '' ?>"
                action="<?= base_url('artesa/pix/salvar') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="chavePix" class="form-label fw-bold">Chave Pix</label>
                    <input type="text" name="chave_pix" id="chavePix" class="form-control form-control-lg"
                        maxlength="77" value="<?= esc($artesao->chave_pix ?? '', 'attr') ?>"
                        placeholder="Digite a chave que cadastrou no banco" aria-describedby="orientacoesPix"
                        autocomplete="off" required>
                    <div id="orientacoesPix" class="small text-fendi mt-2">
                        <strong>Como digitar sua chave Pix:</strong>
                        <ul class="mb-0 ps-3">
                            <li><strong>CPF:</strong> 11 números, sem pontos ou traço. Ex.: <code>12345678901</code></li>
                            <li><strong>CNPJ:</strong> 14 números, sem pontuação. Ex.: <code>12345678000199</code></li>
                            <li><strong>Celular:</strong> <code>+55</code> + DDD + número, sem espaços. Ex.: <code>+5527999991234</code></li>
                            <li><strong>E-mail:</strong> completo, como <code>contato@exemplo.com.br</code></li>
                            <li><strong>Chave aleatória:</strong> copie o código completo do banco, com os hífens.</li>
                        </ul>
                        <span class="d-block mt-2">Os exemplos mostram apenas o formato. Use sua própria chave cadastrada no banco.</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="cidadePix" class="form-label fw-bold">Cidade da artesã</label>
                    <input type="text" name="cidade_pix" id="cidadePix" class="form-control form-control-lg"
                        maxlength="60" value="<?= esc($artesao->cidade_pix ?? '', 'attr') ?>"
                        placeholder="Ex.: Serra" aria-describedby="orientacoesCidadePix" required>
                    <div id="orientacoesCidadePix" class="form-text">
                        Digite somente o nome da cidade, sem estado, números ou CEP. Ex.: Serra.
                    </div>
                </div>
                <?php if ($pixCadastrado): ?>
                    <p class="text-fendi small">
                        A mudança será utilizada nas próximas cobranças. Códigos Pix já gerados não serão alterados.
                    </p>
                <?php endif; ?>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-lg text-white" style="background:#932121;">
                        Salvar dados do Pix
                    </button>
                    <?php if ($pixCadastrado): ?>
                        <button type="button" class="btn btn-lg btn-outline-secondary" id="btnCancelarEdicaoPix">
                            Cancelar edição
                        </button>
                    <?php endif; ?>
                </div>
            </form>
            <p class="text-fendi small mt-3 mb-0">
                O sistema não consulta seu banco automaticamente. Confirme o pagamento no extrato antes de liberar um pedido.
            </p>
        </div>

        <h2 class="secaoApoioTitulo" id="precificacao">Configurações de preços</h2>
        <div class="card p-4 mb-4">
            <p>Estes valores são referências para calcular sugestões de preço. Cada artesã pode definir os seus. Alterá-los não muda o preço das peças já cadastradas.</p>
            <form action="<?= base_url('artesa/precificacao/salvar') ?>" method="post">
                <?= csrf_field() ?>
                <label for="valorHora" class="form-label fw-bold">Quanto vale uma hora do seu trabalho? (R$)</label>
                <input id="valorHora" name="valor_hora" type="number" min="0" max="99999999.99" step="0.01"
                    class="form-control form-control-lg mb-3" value="<?= esc((string) ($artesao->valor_hora ?? 15), 'attr') ?>" required>
                <label for="margemLucro" class="form-label fw-bold">Margem de lucro desejada (%)</label>
                <input id="margemLucro" name="margem_lucro" type="number" min="0" max="99.99" step="0.01"
                    class="form-control form-control-lg" value="<?= esc((string) ($artesao->margem_lucro ?? 30), 'attr') ?>" required>
                <p class="mt-2">É a parte do preço final que deve sobrar depois de pagar o material e o trabalho. Ex.: 30% de R$ 100 são R$ 30.</p>
                <button type="submit" class="btn btn-lg btnPreco" style="background:#8c2c36;color:#fff">Salvar valores de referência</button>
            </form>
        </div>

        <h2 class="secaoApoioTitulo">Rentabilidade das peças</h2>
        <div class="card p-3 mb-4">
            <p>Estimativa por peça com os custos informados e o valor da hora atual. Não inclui frete nem outras despesas e não representa lucro de vendas já realizadas.</p>
            <div class="table-responsive">
                <table class="table align-middle tabelaMobile" role="table" aria-label="Rentabilidade das peças">
                    <thead><tr><th scope="col">Peça</th><th scope="col">Preço</th><th scope="col">Custo</th><th scope="col">Lucro estimado</th></tr></thead>
                    <tbody>
                    <?php foreach ($produtos as $peca): ?>
                        <tr>
                            <td data-rotulo="Peça"><a class="text-vinho" href="<?= base_url('artesa/produtos/editar/' . (int) $peca->id) ?>"><?= esc($peca->nome) ?></a></td>
                            <td data-rotulo="Preço">R$ <?= number_format((float) $peca->preco, 2, ',', '.') ?></td>
                            <?php if ($peca->custo_material !== null && $peca->horas_trabalhadas !== null): ?>
                                <?php
                                $calculo = (new \App\Services\PrecificacaoService())->calcular((float) $peca->custo_material, (float) $peca->horas_trabalhadas, (float) ($artesao->valor_hora ?? 15), (float) ($artesao->margem_lucro ?? 30));
                                $lucro = (float) $peca->preco - $calculo['custo'];
                                ?>
                                <td data-rotulo="Custo">R$ <?= number_format($calculo['custo'], 2, ',', '.') ?></td>
                                <td data-rotulo="Lucro estimado" class="fw-bold <?= $lucro < 0 ? 'text-danger' : 'text-success' ?>">R$ <?= number_format($lucro, 2, ',', '.') ?><?= $lucro < 0 ? ' (prejuízo estimado)' : '' ?></td>
                            <?php else: ?>
                                <td colspan="2">Custos não informados</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($produtos)): ?><tr><td colspan="4">Nenhuma peça cadastrada.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <h2 class="secaoApoioTitulo">Carteira Nacional do Artesão</h2>
        <div class="card p-4 mb-4">
            <p>A carteira reconhece a atividade artesanal e pode facilitar a participação em feiras e ações de capacitação. A emissão é gratuita e depende de cadastro e avaliação da produção.</p>
            <a class="btn btn-lg btnPreco" style="background:#8c2c36;color:#fff" href="https://www.gov.br/pt-br/servicos/obter-carteira-nacional-do-artesao-sistema-de-informacoes-cadastrais-do-artesanato-brasileiro-sicab" target="_blank" rel="noopener noreferrer">Veja como solicitar no Gov.br</a>
        </div>

		<h2 class="secaoApoioTitulo">Perfil da Artesã</h2>

		<div class="cardConfig">
			<div class="cardConfigItem">
				<div class="cardConfigIcone" style="background-color: #fdf6f6; color: #932121;">
					<span class="material-symbols-outlined">manage_accounts</span>
				</div>
				<div class="cardConfigTexto">
					<strong>Nome e Dados Pessoais</strong>
					<span><?= esc($usuario->nome) ?></span>
				</div>
				<div class="cardConfigAcao">
					<span class="badgeEmBreve">Edição em Breve</span>
				</div>
			</div>

			<div class="cardConfigItem">
				<div class="cardConfigIcone">
					<span class="material-symbols-outlined">email</span>
				</div>
				<div class="cardConfigTexto">
					<strong>E-mail de Acesso</strong>
					<span><?= esc($usuario->email) ?></span>
				</div>
				<div class="cardConfigAcao">
					<span class="badgeEmBreve">Em Breve</span>
				</div>
			</div>

			<div class="cardConfigItem">
				<div class="cardConfigIcone">
					<span class="material-symbols-outlined">lock</span>
				</div>
				<div class="cardConfigTexto">
					<strong>Alterar Senha</strong>
					<span>Última alteração: há 3 meses</span>
				</div>
				<div class="cardConfigAcao">
					<span class="badgeEmBreve">Em Breve</span>
				</div>
			</div>
		</div>

		<h2 class="secaoApoioTitulo" id="suporte-whatsapp">Precisa de Ajuda?</h2>

		<div class="cardConfig">
			<div class="cardConfigItem">
				<div class="cardConfigIcone" style="background-color: #e8f9f0; color: #25D366;">
					<span class="material-symbols-outlined">support_agent</span>
				</div>
				<div class="cardConfigTexto">
					<strong>Falar com o Suporte do Crochettei</strong>
					<span><?= $linkSuporte ? 'Tire suas dúvidas pelo WhatsApp.' : 'O contato de suporte ainda não está configurado.' ?></span>
				</div>
				<div class="cardConfigAcao">
					<?php if ($linkSuporte): ?>
                        <a href="<?= esc($linkSuporte, 'attr') ?>" target="_blank" rel="noopener noreferrer"
                            class="linkConfigItem" aria-label="Abrir o suporte no WhatsApp com mensagem pronta">
                            Falar no WhatsApp →
                        </a>
                    <?php else: ?>
                        <span class="badgeEmBreve">Contato indisponível</span>
                    <?php endif; ?>
				</div>
			</div>
		</div>

		<div class="mt-4">
			<a href="<?= base_url('artesa/dashboard') ?>"
				class="btnVoltarPainelArtesa"
				aria-label="Voltar para o painel principal da artesã">
				<span class="material-symbols-outlined">arrow_back</span>
				Voltar ao Painel Principal da Artesã
			</a>
		</div>

	</main>

	<footer class="footerBottom p-4 mt-auto bg-offwhite border-top border-fendi" style="background-color: #f8f6f0; border-top: 1px solid #e2dcd5; text-align: center;">
		<p style="font-family: 'Quicksand', sans-serif; color: #7e6f67;">Feito com <span class="material-symbols-outlined footerHeart" style="color: #932121; font-size: 1.1em; vertical-align: middle;">favorite</span> por Crochettei © 2026</p>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous"></script>
<script>
    // Mostra a edição apenas quando a artesã pedir.
    const btnEditarPix = document.getElementById('btnEditarPix');
    const btnCancelarEdicaoPix = document.getElementById('btnCancelarEdicaoPix');
    const dadosPixSalvos = document.getElementById('dadosPixSalvos');
    const formCadastroPix = document.getElementById('formCadastroPix');

    if (btnEditarPix && dadosPixSalvos && formCadastroPix) {
        btnEditarPix.addEventListener('click', function () {
            dadosPixSalvos.classList.add('d-none');
            formCadastroPix.classList.remove('d-none');
            btnEditarPix.setAttribute('aria-expanded', 'true');
            document.getElementById('chavePix').focus();
        });
    }

    if (btnCancelarEdicaoPix && dadosPixSalvos && formCadastroPix) {
        btnCancelarEdicaoPix.addEventListener('click', function () {
            formCadastroPix.reset();
            formCadastroPix.classList.add('d-none');
            dadosPixSalvos.classList.remove('d-none');
            btnEditarPix.setAttribute('aria-expanded', 'false');
        });
    }
</script>
</body>

</html>
