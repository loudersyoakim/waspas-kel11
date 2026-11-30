<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAtributToKriteriaTable extends Migration
{
    public function up()
    {
        $fields = [
            'atribut' => [
                'type'       => 'CHAR',
                'constraint' => 10,
                'null'       => false,
                'default'    => 'benefit',
                'after'      => 'bobot_kriteria',
            ],
        ];
        $this->forge->addColumn('kriteria', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('kriteria', 'atribut');
    }
}
