const botaoAudio = document.getElementById('ouvirResumo');
const avisoAudio = document.getElementById('avisoAudio');

if (botaoAudio) {
    if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
        botaoAudio.disabled = true;
        avisoAudio.hidden = false;
    } else {
        let lendo = false;
        function terminarAudio() {
            lendo = false;
            botaoAudio.textContent = 'Ouvir meu resumo';
            botaoAudio.setAttribute('aria-pressed', 'false');
        }
        botaoAudio.setAttribute('aria-pressed', 'false');
        botaoAudio.addEventListener('click', function () {
            if (lendo) {
                window.speechSynthesis.cancel();
                terminarAudio();
                return;
            }
            avisoAudio.hidden = true;
            const fala = new SpeechSynthesisUtterance(botaoAudio.dataset.texto);
            fala.lang = 'pt-BR';
            fala.rate = 0.9;
            const voz = window.speechSynthesis.getVoices().find(v => v.lang.toLowerCase().replace('_', '-') === 'pt-br');
            if (voz) fala.voice = voz;
            fala.onend = terminarAudio;
            fala.onerror = function (evento) {
                terminarAudio();
                if (evento.error !== 'canceled' && evento.error !== 'interrupted') avisoAudio.hidden = false;
            };
            lendo = true;
            botaoAudio.textContent = 'Parar áudio';
            botaoAudio.setAttribute('aria-pressed', 'true');
            window.speechSynthesis.speak(fala);
        });
        window.addEventListener('pagehide', function () {
            if (lendo) window.speechSynthesis.cancel();
        });
    }
}
