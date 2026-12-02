<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionarDataRecebimento extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pagamentos', [
            'recebido_em' => ['type' => 'DATETIME', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pagamentos', 'recebido_em');
    }
}
