// Reduz fotos grandes no navegador antes de enviar ao servidor.
const LIMITE_FOTO = 2 * 1024 * 1024;
const ALVO_FOTO = 1024 * 1024;

async function comprimirFotoProduto(arquivo) {
    if (!['image/jpeg', 'image/png'].includes(arquivo.type)) {
        throw new Error('Escolha uma foto no formato JPG ou PNG.');
    }

    const url = URL.createObjectURL(arquivo);
    try {
        const imagem = new Image();
        await new Promise((resolve, reject) => {
            imagem.onload = resolve;
            imagem.onerror = () => reject(new Error('Não foi possível abrir a foto. Escolha outra.'));
            imagem.src = url;
        });

        // Preserva arquivos pequenos; reduz resolução de fotos muito grandes.
        if (arquivo.size <= ALVO_FOTO && Math.max(imagem.naturalWidth, imagem.naturalHeight) <= 1600) {
            return arquivo;
        }

        const canvas = document.createElement('canvas');
        const contexto = canvas.getContext('2d');
        if (!contexto) throw new Error('Não foi possível preparar a foto neste navegador.');
        let escala = Math.min(1, 1600 / Math.max(imagem.naturalWidth, imagem.naturalHeight));

        // Tenta qualidades menores e, se necessário, reduz também as dimensões.
        for (let tentativa = 0; tentativa < 4; tentativa++) {
            canvas.width = Math.max(1, Math.round(imagem.naturalWidth * escala));
            canvas.height = Math.max(1, Math.round(imagem.naturalHeight * escala));
            contexto.fillStyle = '#ffffff';
            contexto.fillRect(0, 0, canvas.width, canvas.height);
            contexto.drawImage(imagem, 0, 0, canvas.width, canvas.height);

            for (const qualidade of [0.85, 0.7, 0.55]) {
                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', qualidade));
                if (blob && blob.type === 'image/jpeg' && blob.size > 0 && blob.size <= ALVO_FOTO) {
                    return new File([blob], 'foto-produto.jpg', { type: 'image/jpeg' });
                }
            }
            escala *= 0.75;
        }
        throw new Error('Não consegui reduzir a foto. Escolha outra imagem.');
    } finally {
        URL.revokeObjectURL(url);
    }
}

function prepararFotoProduto(input, status, mostrarPreview) {
    if (!input || !status) return;
    let selecao = 0;
    let previewUrl = '';
    let pendente = false;
    let erroFoto = '';

    function atualizarPreview(arquivo) {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = arquivo ? URL.createObjectURL(arquivo) : '';
        mostrarPreview(previewUrl);
    }

    input.addEventListener('change', async () => {
        const atual = ++selecao;
        const arquivo = input.files[0];
        erroFoto = '';
        pendente = false;
        input.setCustomValidity('');
        status.textContent = '';
        status.classList.remove('text-danger');
        atualizarPreview(null);
        if (!arquivo) return;

        pendente = true;
        input.setCustomValidity('Aguarde enquanto preparamos a foto.');
        status.textContent = 'Preparando sua foto...';

        try {
            const foto = await comprimirFotoProduto(arquivo);
            if (atual !== selecao) return;

            if (foto !== arquivo) {
                const arquivos = new DataTransfer();
                arquivos.items.add(foto);
                input.files = arquivos.files;
            }
            if (!input.files[0] || input.files[0].size > LIMITE_FOTO) {
                throw new Error('Não foi possível reduzir a foto para o limite permitido.');
            }

            input.setCustomValidity('');
            status.textContent = 'Foto pronta!';
            atualizarPreview(input.files[0]);
        } catch (erro) {
            if (atual !== selecao) return;
            erroFoto = erro instanceof Error && erro.message.startsWith('Escolha')
                ? erro.message : 'Não foi possível preparar a foto. Escolha outra imagem JPG ou PNG.';
            input.setCustomValidity(erroFoto);
            status.textContent = erroFoto;
            status.classList.add('text-danger');
        } finally {
            if (atual === selecao) pendente = false;
        }
    });

    // Impede o envio enquanto a foto está sendo preparada, inclusive no wizard.
    input.form?.addEventListener('submit', event => {
        if (pendente || erroFoto || (input.required && !input.files.length)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            status.textContent = pendente ? 'Aguarde a foto ficar pronta.' : erroFoto || 'Escolha uma foto da peça.';
            status.scrollIntoView({ block: 'center', behavior: 'smooth' });
        }
    }, true);
}
