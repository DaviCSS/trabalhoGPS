<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PagamentoModel extends Model
{
    protected $table      = 'pagamentos';
    protected $primaryKey = 'id_pagamento';
    protected $returnType = 'object';

    protected $allowedFields = [
        'id_pedido',
        'metodo',
        'status',
        'valor',
        'gateway_ref',
        'pix_copia_cola',
        'recebido_em',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Busca o pagamento de um pedido específico.
     */
    public function buscarPorPedido(int $id_pedido): ?object
    {
        return $this->where('id_pedido', $id_pedido)->first();
    }

    /**
     * Atualiza o status do pagamento.
     */
    public function atualizarStatus(int $id_pagamento, string $novoStatus): bool
    {
        $validos = ['pendente', 'aprovado', 'recusado', 'estornado'];
        if (!in_array($novoStatus, $validos, true)) {
            return false;
        }

        $dados = ['status' => $novoStatus];
        if ($novoStatus === 'aprovado') {
            $pagamento = $this->find($id_pagamento);
            if (!$pagamento) {
                return false;
            }
            // Preserva a primeira confirmação, inclusive em reprocessamentos.
            $dados['recebido_em'] = $pagamento->recebido_em
                ?? ($pagamento->status === 'aprovado' ? ($pagamento->updated_at ?? $pagamento->created_at) : date('Y-m-d H:i:s'));
        }
        return $this->update($id_pagamento, $dados);
    }
}
