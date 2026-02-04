<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('buku')->insert([
            [
                'id_buku' => 1,
                'kode_buku' => 'BK001',
                'judul_buku' => 'Laravel untuk Pemula',
                'penulis' => 'Fahmy',
                'penerbit' => 'Tech Press',
                'tanggal_terbit' => '2023-01-01',
                'kategori_id' => 2,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
                'sampul' => '1.jpg',
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dignissimos animi, rerum accusamus repudiandae aspernatur
                                laborum maiores quae recusandae laudantium assumenda magni fugiat totam illo molestias molestiae excepturi commodi
                                quo officiis reiciendis quas impedit. Dolores recusandae aperiam vitae perferendis ab suscipit porro qui nisi iste
                                repellendus, autem necessitatibus explicabo minima repudiandae facere obcaecati praesentium culpa assumenda,
                                reprehenderit soluta quasi magnam quas. Dolore nam provident sit laboriosam dolores aperiam amet recusandae
                                repudiandae illo voluptas? Cum quo necessitatibus deleniti? Eius ab enim numquam et dolore, modi perferendis
                                distinctio voluptate libero recusandae, animi, placeat vitae error fugit odio! Quisquam consectetur nihil
                                perspiciatis quae quo odio nulla nostrum distinctio ipsa exercitationem, repellat odit enim aliquid? Soluta,
                                explicabo distinctio. Blanditiis necessitatibus pariatur sint ipsam nihil, dolor ducimus cupiditate fugiat
                                delectus distinctio nesciunt facilis at ad veritatis? Rerum at praesentium labore, harum eligendi reiciendis
                                commodi adipisci ut vel. Repellendus quod velit esse cumque, quo commodi eveniet doloribus magnam enim iste
                                doloremque dicta iusto totam. Distinctio repellendus cupiditate amet reiciendis, quibusdam tempora doloremque
                                non quae perferendis. Ex nobis repellendus voluptatem. Nesciunt est sint laboriosam laudantium repellat et,
                                maxime impedit voluptate beatae animi nisi! Pariatur, veniam veritatis aspernatur repudiandae praesentium
                                distinctio, laudantium aliquid porro nobis, itaque quam omnis sapiente?'
            ]
        ]);
    }
}
