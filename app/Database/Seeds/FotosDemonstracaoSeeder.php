<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Baixa fotos de referência uma única vez e troca somente os links
 * antigos dos produtos de demonstração. Não altera fotos cadastradas.
 */
class FotosDemonstracaoSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $fotos = [
            ['https://loremflickr.com/600/400/amigurumi', 'urso.jpg', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a8/Amigurumi-bear.jpg/960px-Amigurumi-bear.jpg'],
            ['https://loremflickr.com/600/400/rug', 'tapete.jpg', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a8/RagRug.jpg/960px-RagRug.jpg'],
            ['https://loremflickr.com/600/400/sweater,crochet', 'blusa.jpg', 'https://upload.wikimedia.org/wikipedia/commons/2/2e/Basic_long_shrug.jpg'],
            ['https://loremflickr.com/600/400/blanket,crochet', 'manta.jpg', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0e/Crocheted_Blanket.jpg/960px-Crocheted_Blanket.jpg'],
            ['https://loremflickr.com/600/400/octopus,amigurumi', 'polvo.jpg', 'https://upload.wikimedia.org/wikipedia/commons/8/8e/O%C5%9Bmiorniczka_dla_wcze%C5%9Bniaka_2.jpg'],
            ['https://loremflickr.com/600/400/tablemat,crochet', 'sousplat.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Grannysquareplacemat.jpg/960px-Grannysquareplacemat.jpg'],
        ];
        $pasta = ROOTPATH . 'public/img/demonstracao/';
        $falhas = 0;

        foreach ($fotos as [$antiga, $arquivo, $origem]) {
            if ($db->table('produtos')->where('imagem_path', $antiga)->countAllResults() === 0) {
                continue;
            }

            $destino = $pasta . $arquivo;

            if (!$this->jpegValido($destino)) {
                try {
                    $cliente = \Config\Services::curlrequest([
                        'timeout' => 20,
                        'connect_timeout' => 8,
                        'http_errors' => false,
                        'allow_redirects' => false,
                        'headers' => ['User-Agent' => 'CrochetteiAcademicDemo/1.0 (+https://github.com/DaviCSS/trabalhoGPS)'],
                    ], null, null, false);
                    $resposta = $cliente->get($origem);
                    $dados = $resposta->getBody();
                    $info = @getimagesizefromstring($dados);
                    if ($resposta->getStatusCode() !== 200 || strlen($dados) > 2 * 1024 * 1024
                        || !$info || $info['mime'] !== 'image/jpeg') {
                        throw new \RuntimeException('Foto não disponível ou inválida.');
                    }
                    if (file_put_contents($destino . '.tmp', $dados, LOCK_EX) !== strlen($dados)
                        || !rename($destino . '.tmp', $destino)) {
                        throw new \RuntimeException('Não foi possível gravar a foto.');
                    }
                } catch (\Throwable $e) {
                    if (is_file($destino . '.tmp')) {
                        unlink($destino . '.tmp');
                    }
                    echo "Não foi possível baixar {$arquivo}. Você pode repetir este seeder.\n";
                    $falhas++;
                    continue;
                }
            }

            $db->table('produtos')->where('imagem_path', $antiga)
                ->update(['imagem_path' => 'img/demonstracao/' . $arquivo]);
            echo "Foto atualizada: {$arquivo}\n";
        }

        echo $falhas === 0
            ? "Fotos de demonstração atualizadas. Nenhuma foto cadastrada foi substituída.\n"
            : "{$falhas} foto(s) não baixadas; os links antigos foram preservados.\n";
    }

    private function jpegValido(string $arquivo): bool
    {
        if (!is_file($arquivo) || filesize($arquivo) > 2 * 1024 * 1024) {
            return false;
        }
        $info = @getimagesize($arquivo);
        return $info !== false && $info['mime'] === 'image/jpeg';
    }
}
