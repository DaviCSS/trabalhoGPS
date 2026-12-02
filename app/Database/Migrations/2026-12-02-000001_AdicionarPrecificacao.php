<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionarPrecificacao extends Migration
{
    public function up()
    {
        // Valores iniciais de referência, personalizados por artesã.
        $this->forge->addColumn('artesaos', [
            'valor_hora' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 15.00],
            'margem_lucro' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 30.00],
        ]);

        // Produtos antigos continuam válidos sem os dados opcionais.
        $this->forge->addColumn('produtos', [
            'custo_material' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'horas_trabalhadas' => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produtos', ['custo_material', 'horas_trabalhadas']);
        $this->forge->dropColumn('artesaos', ['valor_hora', 'margem_lucro']);
    }
}
