<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'       => 'The Great Gatsby',
                'author'      => 'F. Scott Fitzgerald',
                'description' => 'A story of late-night parties and lost love.',
            ],
            [
                'title'       => '1984',
                'author'      => 'George Orwell',
                'description' => 'A dystopian novel about totalitarianism.',
            ],
        ];

        // Using Query Builder
        $this->db->table('books')->insertBatch($data);
    }
}
