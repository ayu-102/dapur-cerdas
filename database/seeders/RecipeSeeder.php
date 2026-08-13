<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Recipe;
use App\Models\Ingredient;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Nasi Goreng Telur',
                'description' => 'Nasi goreng sederhana nan lezat dengan bumbu rumahan yang gampang dicari.',
                'cooking_time_minutes' => 15,
                'instructions' => "1. Panaskan minyak di wajan.\n2. Buat orak-arik telur, lalu sisihkan di pinggir wajan.\n3. Masukkan bawang merah dan bawang putih cincang, tumis hingga harum.\n4. Masukkan cabai (jika suka pedas).\n5. Masukkan nasi putih, tambahkan kecap manis, garam, dan lada.\n6. Aduk rata hingga nasi tidak menggumpal dan bumbu meresap.\n7. Angkat dan sajikan hangat.",
                'ingredients' => [
                    ['name' => 'Nasi Putih', 'amount' => '2 piring'],
                    ['name' => 'Telur', 'amount' => '2 butir'],
                    ['name' => 'Bawang Merah', 'amount' => '4 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '2 siung'],
                    ['name' => 'Kecap', 'amount' => '2 sdm'],
                    ['name' => 'Cabai', 'amount' => '3 buah'],
                    ['name' => 'Minyak Goreng', 'amount' => '2 sdm'],
                ]
            ],
            [
                'title' => 'Telur Kecap',
                'description' => 'Menu andalan akhir bulan yang sangat cepat dibuat dan nikmat disantap dengan nasi hangat.',
                'cooking_time_minutes' => 10,
                'instructions' => "1. Ceplok telur satu per satu hingga tingkat kematangan yang diinginkan, sisihkan.\n2. Tumis irisan bawang merah dan bawang putih hingga layu dan harum.\n3. Tambahkan sedikit air, lalu masukkan kecap manis, garam, dan sedikit lada.\n4. Masukkan telur ceplok ke dalam bumbu.\n5. Masak sebentar hingga bumbu kecap meresap dan sedikit mengental.\n6. Angkat dan hidangkan.",
                'ingredients' => [
                    ['name' => 'Telur', 'amount' => '3 butir'],
                    ['name' => 'Bawang Merah', 'amount' => '3 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '2 siung'],
                    ['name' => 'Kecap', 'amount' => '4 sdm'],
                    ['name' => 'Air', 'amount' => '50 ml'],
                    ['name' => 'Minyak Goreng', 'amount' => 'secukupnya'],
                ]
            ],
            [
                'title' => 'Tumis Tahu Bawang',
                'description' => 'Lauk tahu putih yang ditumis pedas gurih dengan aroma bawang yang menggugah selera.',
                'cooking_time_minutes' => 15,
                'instructions' => "1. Potong tahu bentuk dadu kecil, goreng setengah matang agar tidak mudah hancur, tiriskan.\n2. Tumis bawang merah, bawang putih, dan cabai yang sudah diiris hingga harum.\n3. Masukkan tahu ke dalam tumisan.\n4. Tambahkan sedikit garam, gula, dan penyedap jika suka.\n5. Aduk hingga rata, angkat dan sajikan.",
                'ingredients' => [
                    ['name' => 'Tahu', 'amount' => '1 kotak besar'],
                    ['name' => 'Bawang Merah', 'amount' => '4 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '3 siung'],
                    ['name' => 'Cabai', 'amount' => '5 buah'],
                    ['name' => 'Minyak Goreng', 'amount' => '2 sdm'],
                ]
            ],
            [
                'title' => 'Omelet Sayur',
                'description' => 'Telur dadar tebal yang kaya akan sayuran. Cocok untuk sarapan sehat keluarga.',
                'cooking_time_minutes' => 12,
                'instructions' => "1. Potong korek api wortel dan iris tipis kol.\n2. Cincang halus bawang merah dan bawang putih.\n3. Kocok telur dalam mangkuk, masukkan wortel, kol, dan bawang.\n4. Tambahkan garam dan merica, aduk rata.\n5. Panaskan minyak sedikit di teflon, tuang adonan telur.\n6. Masak dengan api kecil, balik perlahan agar matang merata.\n7. Angkat dan potong sesuai selera.",
                'ingredients' => [
                    ['name' => 'Telur', 'amount' => '3 butir'],
                    ['name' => 'Wortel', 'amount' => '1 buah'],
                    ['name' => 'Kol', 'amount' => '3 lembar'],
                    ['name' => 'Bawang Merah', 'amount' => '2 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '1 siung'],
                    ['name' => 'Garam', 'amount' => '1 sdt'],
                ]
            ],
            [
                'title' => 'Ayam Goreng Simple',
                'description' => 'Ayam goreng dengan bumbu dasar sederhana yang meresap sempurna.',
                'cooking_time_minutes' => 30,
                'instructions' => "1. Haluskan bawang putih, kunyit, dan garam.\n2. Lumuri potongan ayam dengan bumbu halus, remas-remas dan diamkan sekitar 15 menit agar bumbu meresap.\n3. Panaskan minyak banyak dengan api sedang.\n4. Goreng ayam hingga kuning kecoklatan dan matang bagian dalamnya.\n5. Angkat dan tiriskan.",
                'ingredients' => [
                    ['name' => 'Ayam', 'amount' => '500 gram'],
                    ['name' => 'Bawang Putih', 'amount' => '5 siung'],
                    ['name' => 'Kunyit', 'amount' => '2 ruas jari'],
                    ['name' => 'Garam', 'amount' => '1.5 sdt'],
                    ['name' => 'Minyak Goreng', 'amount' => '500 ml'],
                ]
            ],
            [
                'title' => 'Tumis Buncis Telur',
                'description' => 'Sayur buncis garing yang berpadu dengan orak-arik telur gurih.',
                'cooking_time_minutes' => 15,
                'instructions' => "1. Iris serong buncis tipis-tipis.\n2. Orak-arik telur di wajan, sisihkan di pinggir.\n3. Tumis irisan bawang merah dan bawang putih hingga wangi.\n4. Masukkan buncis, aduk rata bersama bumbu dan telur.\n5. Tambahkan garam, lada, dan sedikit air agar buncis cepat matang namun tetap renyah.\n6. Angkat setelah air menyusut.",
                'ingredients' => [
                    ['name' => 'Buncis', 'amount' => '200 gram'],
                    ['name' => 'Telur', 'amount' => '1 butir'],
                    ['name' => 'Bawang Merah', 'amount' => '3 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '2 siung'],
                    ['name' => 'Minyak Goreng', 'amount' => '2 sdm'],
                ]
            ],
            [
                'title' => 'Tahu Kecap Pedas',
                'description' => 'Tahu goreng dengan siraman bumbu kecap pedas manis yang kental.',
                'cooking_time_minutes' => 20,
                'instructions' => "1. Potong tahu, goreng hingga berkulit, sisihkan.\n2. Iris bawang merah, bawang putih, dan cabai.\n3. Tumis irisan bumbu hingga harum dan matang.\n4. Tuangkan kecap manis, tambahkan sedikit air.\n5. Masukkan tahu yang sudah digoreng.\n6. Masak hingga air menyusut dan kecap terkaramelisasi membungkus tahu.",
                'ingredients' => [
                    ['name' => 'Tahu', 'amount' => '4 buah'],
                    ['name' => 'Kecap', 'amount' => '4 sdm'],
                    ['name' => 'Cabai', 'amount' => '6 buah'],
                    ['name' => 'Bawang Merah', 'amount' => '3 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '2 siung'],
                ]
            ],
            [
                'title' => 'Sayur Sop Ayam',
                'description' => 'Kuah bening sayur sop dengan kaldu ayam asli yang menyegarkan badan.',
                'cooking_time_minutes' => 45,
                'instructions' => "1. Rebus ayam dengan air mendidih untuk membuat kaldu, kecilkan api.\n2. Tumis bawang putih memar hingga harum, masukkan ke dalam rebusan kaldu ayam.\n3. Masukkan potongan wortel dan kentang terlebih dahulu karena lebih lama empuk.\n4. Setelah empuk, masukkan irisan kol dan bakso (jika ada).\n5. Bumbui dengan garam, lada, dan penyedap.\n6. Sesaat sebelum dimatikan, taburkan irisan daun bawang dan seledri.",
                'ingredients' => [
                    ['name' => 'Ayam', 'amount' => '250 gram'],
                    ['name' => 'Wortel', 'amount' => '2 buah'],
                    ['name' => 'Kentang', 'amount' => '1 buah'],
                    ['name' => 'Kol', 'amount' => '1/4 bonggol'],
                    ['name' => 'Bawang Putih', 'amount' => '3 siung'],
                    ['name' => 'Daun Bawang', 'amount' => '1 batang'],
                ]
            ],
            [
                'title' => 'Mie Goreng Jawa',
                'description' => 'Mie goreng manis gurih khas Jawa dengan suwiran ayam dan telur.',
                'cooking_time_minutes' => 25,
                'instructions' => "1. Rebus mie telur hingga matang, tiriskan dan lumuri sedikit minyak agar tidak lengket.\n2. Haluskan bawang merah dan bawang putih, tumis hingga harum.\n3. Sisihkan bumbu, orak-arik telur di wajan yang sama.\n4. Masukkan suwiran ayam, kol, dan wortel iris, aduk rata.\n5. Masukkan mie, tambahkan kecap manis, lada, dan garam.\n6. Aduk cepat di atas api besar agar ada aroma wok hei. Angkat.",
                'ingredients' => [
                    ['name' => 'Mie Telur', 'amount' => '1 bungkus'],
                    ['name' => 'Telur', 'amount' => '1 butir'],
                    ['name' => 'Ayam', 'amount' => '100 gram (direbus)'],
                    ['name' => 'Bawang Merah', 'amount' => '4 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '3 siung'],
                    ['name' => 'Kecap', 'amount' => '3 sdm'],
                    ['name' => 'Kol', 'amount' => 'secukupnya'],
                ]
            ],
            [
                'title' => 'Nasi Gila',
                'description' => 'Olahan sosis, bakso, dan telur dengan saus gurih pedas yang disiram ke atas nasi putih.',
                'cooking_time_minutes' => 20,
                'instructions' => "1. Potong sosis dan bakso sesuai selera.\n2. Tumis irisan bawang merah, bawang putih, dan cabai hingga layu.\n3. Masukkan sosis dan bakso, aduk hingga berubah warna.\n4. Masukkan telur lalu orak-arik cepat.\n5. Tuang kecap manis, saus sambal/tomat, dan sedikit air.\n6. Bumbui dengan lada dan garam, masak hingga kuah mengental.\n7. Siramkan ke atas sepiring nasi putih hangat.",
                'ingredients' => [
                    ['name' => 'Nasi Putih', 'amount' => '1 piring'],
                    ['name' => 'Sosis', 'amount' => '2 buah'],
                    ['name' => 'Bakso', 'amount' => '4 butir'],
                    ['name' => 'Telur', 'amount' => '1 butir'],
                    ['name' => 'Bawang Merah', 'amount' => '3 siung'],
                    ['name' => 'Bawang Putih', 'amount' => '2 siung'],
                    ['name' => 'Kecap', 'amount' => '2 sdm'],
                    ['name' => 'Cabai', 'amount' => '3 buah'],
                ]
            ]
        ];

        foreach ($recipes as $data) {
            $recipe = Recipe::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'cooking_time_minutes' => $data['cooking_time_minutes'],
                'instructions' => $data['instructions'],
            ]);

            foreach ($data['ingredients'] as $ingData) {
                // Gunakan firstOrCreate untuk bahan agar ID-nya tidak duplikat
                $ingredient = Ingredient::firstOrCreate(['name' => $ingData['name']]);

                // Attach bahan ke resep dengan atribut pivot (amount)
                $recipe->ingredients()->attach($ingredient->id, ['amount' => $ingData['amount']]);
            }
        }
    }
}
