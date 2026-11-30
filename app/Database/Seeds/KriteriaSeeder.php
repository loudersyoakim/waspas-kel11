<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Mengisi 9 kriteria dan bobot sesuai artikel JCoSITTE Vol. 6 No. 2 (2025).
 * Jalankan: php spark db:seed KriteriaSeeder
 */
class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $kriteria = [
            ['Accuracy of Doing Job', 10],
            ['Job Knowledge', 9],
            ['Potential to Learn to Other Section', 7],
            ['Initiative / Motivation', 6],
            ['Hard Working', 7],
            ['Able to Communicate with Others', 7],
            ['Discipline', 6],
            ['Productivity, Efficiency', 4],
            ['Responsibility', 4],
        ];

        $rows = [];
        foreach ($kriteria as [$nama, $bobot]) {
            $rows[] = [
                'kriteria'       => $nama,
                'bobot_kriteria' => $bobot,
                'atribut'        => 'benefit',
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        $this->db->table('kriteria')->insertBatch($rows);
    }
}
