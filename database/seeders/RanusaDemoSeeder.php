<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Business;
use App\Models\BusinessClick;
use App\Models\BusinessOperatingHour;
use App\Models\BusinessPhoto;
use App\Models\BusinessProduct;
use App\Models\BusinessView;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\PromotionPackage;
use App\Models\Region;
use App\Models\Review;
use App\Models\ReviewReply;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\SubmissionHistory;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RanusaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Demo Accounts (Admin, Owners, Users)
        $admin = User::query()->firstOrCreate(
            ['email' => 'ranusa202611@gmail.com'],
            [
                'name' => 'Raka Pratama (Admin RANUSA)',
                'password' => Hash::make('RANUSA_2026'),
                'role' => User::ROLE_ADMIN,
                'phone' => '089504005464',
                'bio' => 'Kurator utama platform eksplorasi potensi daerah Indonesia.',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $owner1 = User::query()->firstOrCreate(
            ['email' => 'owner.ranusa@gmail.com'],
            [
                'name' => 'Bagus Santoso',
                'password' => $password,
                'role' => User::ROLE_OWNER,
                'phone' => '081234567890',
                'bio' => 'Pelaku UMKM kuliner dan kriya tradisional dari Yogyakarta.',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $owner2 = User::query()->firstOrCreate(
            ['email' => 'sari.batik@gmail.com'],
            [
                'name' => 'Sari Kusuma',
                'password' => $password,
                'role' => User::ROLE_OWNER,
                'phone' => '081345678901',
                'bio' => 'Pengrajin batik tulis dan penggerak wisata desa budaya.',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $user1 = User::query()->firstOrCreate(
            ['email' => 'user.ranusa@gmail.com'],
            [
                'name' => 'Nadia Maharani',
                'password' => $password,
                'role' => User::ROLE_USER,
                'phone' => '081567890123',
                'bio' => 'Penjelajah kuliner Nusantara dan penikmat hidden gems lokal.',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $user2 = User::query()->firstOrCreate(
            ['email' => 'naufal.ranusa@gmail.com'],
            [
                'name' => 'Naufal Wijaya',
                'password' => $password,
                'role' => User::ROLE_USER,
                'phone' => '081678901234',
                'bio' => 'Fotografer budaya dan kontributor potensi desa wisata.',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // 2. Categories
        $categoriesData = [
            ['name' => 'Kuliner Tradisional', 'slug' => 'kuliner-tradisional', 'type' => 'culinary', 'icon' => 'utensils', 'description' => 'Sajian resep warisan daerah yang autentik dan kaya rempah.', 'sort_order' => 1],
            ['name' => 'Kriya & Batik', 'slug' => 'kriya-batik', 'type' => 'umkm', 'icon' => 'palette', 'description' => 'Karya tangan perajin lokal mulai dari batik tulis hingga tenun.', 'sort_order' => 2],
            ['name' => 'Kopi & Rempah', 'slug' => 'kopi-rempah', 'type' => 'culinary', 'icon' => 'coffee', 'description' => 'Kedai kopi sangrai lokal dan olahan rempah Nusantara.', 'sort_order' => 3],
            ['name' => 'Wisata Alam', 'slug' => 'wisata-alam', 'type' => 'tourism', 'icon' => 'mountain', 'description' => 'Lanskap alam, perbukitan, air terjun, dan pesisir alami.', 'sort_order' => 4],
            ['name' => 'Desa Budaya', 'slug' => 'desa-budaya', 'type' => 'tourism', 'icon' => 'landmark', 'description' => 'Kampung adat dan ruang hidup pelestarian tradisi daerah.', 'sort_order' => 5],
            ['name' => 'Ekonomi Kreatif', 'slug' => 'ekonomi-kreatif', 'type' => 'creative', 'icon' => 'sparkles', 'description' => 'Studio desain, keramik kontemporer, dan karya inovatif anak bangsa.', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Regions
        $regionsData = [
            ['name' => 'Yogyakarta', 'slug' => 'yogyakarta', 'province' => 'DI Yogyakarta', 'type' => 'kota', 'description' => 'Pusat kebudayaan Jawa dengan denyut kuliner legendaris dan sanggar kriya.', 'image' => 'images/cover-wisata.svg', 'latitude' => -7.795580, 'longitude' => 110.369490, 'is_featured' => true],
            ['name' => 'Surakarta', 'slug' => 'surakarta', 'province' => 'Jawa Tengah', 'type' => 'kota', 'description' => 'Kota batik dan kuliner klasik yang hangat di tepi Bengawan Solo.', 'image' => 'images/cover-umkm.svg', 'latitude' => -7.575489, 'longitude' => 110.824327, 'is_featured' => true],
            ['name' => 'Bandung', 'slug' => 'bandung', 'province' => 'Jawa Barat', 'type' => 'kota', 'description' => 'Lembah kreatif Sunda dengan kekayaan kopi pegunungan dan desain kriya.', 'image' => 'images/cover-kuliner.svg', 'latitude' => -6.917464, 'longitude' => 107.619123, 'is_featured' => true],
            ['name' => 'Ubud, Gianyar', 'slug' => 'ubud-gianyar', 'province' => 'Bali', 'type' => 'kawasan', 'description' => 'Harmoni seni pahat, subak hijau, dan kuliner organik Bali.', 'image' => 'images/cover-hiddengem.svg', 'latitude' => -8.506900, 'longitude' => 115.262500, 'is_featured' => true],
            ['name' => 'Bukittinggi', 'slug' => 'bukittinggi', 'province' => 'Sumatera Barat', 'type' => 'kota', 'description' => 'Ngarai megah Ranah Minang dengan tradisi tenun songket dan kuliner kaya rasa.', 'image' => 'images/cover-wisata.svg', 'latitude' => -0.305540, 'longitude' => 100.369160, 'is_featured' => true],
            ['name' => 'Lombok Tengah', 'slug' => 'lombok-tengah', 'province' => 'Nusa Tenggara Barat', 'type' => 'kabupaten', 'description' => 'Pantai perawan Sasak, desa tenun tradisional, dan bukit savana.', 'image' => 'images/cover-hiddengem.svg', 'latitude' => -8.704200, 'longitude' => 116.271200, 'is_featured' => false],
        ];

        $regions = [];
        foreach ($regionsData as $reg) {
            $regions[$reg['slug']] = Region::query()->firstOrCreate(['slug' => $reg['slug']], $reg);
        }

        // 4. Promotion Packages (Rp30.000 / 30 hari as primary tier)
        $pkgStarter = PromotionPackage::query()->firstOrCreate(
            ['slug' => 'sorotan-nusantara-30'],
            [
                'name' => 'Sorotan Nusantara (30 Hari)',
                'description' => 'Paket promosi utama untuk menampilkan usaha di bagian unggulan, Homepage Spotlight, kampanye diskon, dan analitik performa lengkap.',
                'price' => 30000,
                'duration_days' => 30,
                'max_photos' => 20,
                'max_products' => 50,
                'includes_featured' => true,
                'includes_spotlight' => true,
                'includes_promo_campaign' => true,
                'includes_advanced_analytics' => true,
                'features' => [
                    'Badge Featured & Sponsored resmi di Explore',
                    'Tampil di Homepage Spotlight selama 30 hari',
                    'Kampanye Promo & Diskon Khusus Pengunjung',
                    'Analitik lengkap: Views, Klik WhatsApp & Lokasi',
                    'Kapasitas hingga 20 foto & 50 produk',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        PromotionPackage::query()->firstOrCreate(
            ['slug' => 'sorotan-mingguan-7'],
            [
                'name' => 'Sorotan Akhir Pekan (7 Hari)',
                'description' => 'Promosi cepat selama 7 hari untuk peluncuran produk baru atau acara kuliner lokal.',
                'price' => 12000,
                'duration_days' => 7,
                'max_photos' => 12,
                'max_products' => 25,
                'includes_featured' => true,
                'includes_spotlight' => false,
                'includes_promo_campaign' => true,
                'includes_advanced_analytics' => true,
                'features' => [
                    'Badge Featured di halaman Explore',
                    'Kampanye Promo 7 hari',
                    'Analitik klik WhatsApp & Lokasi',
                    'Kapasitas hingga 12 foto & 25 produk',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        PromotionPackage::query()->firstOrCreate(
            ['slug' => 'sorotan-musiman-90'],
            [
                'name' => 'Sorotan Musiman (90 Hari)',
                'description' => 'Eksposur jangka panjang dengan efisiensi biaya terbaik untuk destinasi dan UMKM unggulan daerah.',
                'price' => 75000,
                'duration_days' => 90,
                'max_photos' => 30,
                'max_products' => 100,
                'includes_featured' => true,
                'includes_spotlight' => true,
                'includes_promo_campaign' => true,
                'includes_advanced_analytics' => true,
                'features' => [
                    'Prioritas Homepage Spotlight 90 hari',
                    'Kampanye Promo Berkelanjutan',
                    'Analitik Performa Lanjutan',
                    'Kapasitas hingga 30 foto & 100 produk',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        // 5. Businesses
        $businessesSeed = [
            [
                'owner' => $owner1,
                'category' => 'kuliner-tradisional',
                'region' => 'yogyakarta',
                'name' => 'Gudeg Pawon Mbah Sastro',
                'slug' => 'gudeg-pawon-mbah-sastro',
                'business_type' => Business::TYPE_CULINARY,
                'is_hidden_gem' => false,
                'is_featured' => true,
                'short_description' => 'Gudeg kayu bakar autentik yang dimasak langsung di tungku tanah liat sejak 1978.',
                'description' => 'Warisan rasa Yogyakarta yang tetap menjaga teknik memasak tradisional menggunakan kayu nangka dan kendil gerabah. Pengunjung dapat melihat langsung proses racikan krecek pedas dan areh kental dari dapur keluarga.',
                'local_story' => 'Bermula dari dapur belakang rumah di Kotagede pada 1978, Mbah Sastro mempertahankan resep tanpa pengawet dengan gula kelapa pilihan dari Kulon Progo.',
                'address' => 'Jl. Mondorakan No. 42, Kotagede, Yogyakarta',
                'latitude' => -7.828412,
                'longitude' => 110.399621,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp18.000 - Rp45.000',
                'cover_image' => 'images/cover-kuliner.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => true,
                'promo_title' => 'Paket Heritage Kotagede',
                'promo_discount' => 'Gratis Wedang Uwuh untuk 2 porsi',
                'products' => [
                    ['name' => 'Nasi Gudeg Komplit Krecek', 'price' => 28000, 'description' => 'Nasi hangat, gudeg nangka muda, sambal goreng krecek, telur pindang, dan areh.', 'is_signature' => true],
                    ['name' => 'Paket Besek Keluarga', 'price' => 95000, 'description' => 'Kemasan besek bambu untuk oleh-oleh 4 porsi tahan 24 jam.', 'is_signature' => true],
                    ['name' => 'Wedang Uwuh Rempah', 'price' => 10000, 'description' => 'Seduhan jahe bakar, secang, cengkeh, dan kayu manis.', 'is_signature' => false],
                ],
            ],
            [
                'owner' => $owner2,
                'category' => 'kriya-batik',
                'region' => 'surakarta',
                'name' => 'Sanggar Batik Tulis Laweyan Sekar',
                'slug' => 'sanggar-batik-tulis-laweyan-sekar',
                'business_type' => Business::TYPE_UMKM,
                'is_hidden_gem' => false,
                'is_featured' => true,
                'short_description' => 'Rumah batik tulis pewarna alam indigo dan soga di jantung Kampung Batik Laweyan.',
                'description' => 'Sanggar yang memberdayakan 18 pembatik perempuan lokal untuk melestarikan motif klasik Sidomukti dan Truntum dengan pewarna alami daun tom, kulit tingi, dan kayu tegeran.',
                'local_story' => 'Setiap helai kain membutuhkan waktu 3 hingga 6 pekan pengerjaan manual menggunakan canting tembaga dan malam sarang lebah.',
                'address' => 'Jl. Dr. Rajiman No. 518, Laweyan, Surakarta',
                'latitude' => -7.571210,
                'longitude' => 110.793410,
                'whatsapp' => '081345678901',
                'price_range' => 'Rp150.000 - Rp1.450.000',
                'cover_image' => 'images/cover-umkm.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => true,
                'promo_title' => 'Workshop Canting Akhir Pekan',
                'promo_discount' => 'Diskon 15% Koleksi Pewarna Alam',
                'products' => [
                    ['name' => 'Kain Batik Tulis Sidomukti Soga', 'price' => 850000, 'description' => 'Kain katun primisima 2,4 meter dengan pewarna soga alam.', 'is_signature' => true],
                    ['name' => 'Syal Ecoprint Daun Jati', 'price' => 175000, 'description' => 'Syal sutra ringan dengan jejak daun jati dan indigo.', 'is_signature' => false],
                ],
            ],
            [
                'owner' => $owner1,
                'category' => 'kopi-rempah',
                'region' => 'bandung',
                'name' => 'Kedai Seduh Puntang & Rempah',
                'slug' => 'kedai-seduh-puntang-rempah',
                'business_type' => Business::TYPE_CULINARY,
                'is_hidden_gem' => true,
                'is_featured' => false,
                'short_description' => 'Roastery mikro biji arabika Gunung Puntang dengan racikan rempah Priangan.',
                'description' => 'Berada di halaman rumah tua berdinding kayu, kedai ini bermitra langsung dengan petani kopi Gunung Puntang untuk menghadirkan seduhan manual brew dan racikan kopi rempah hangat.',
                'local_story' => 'Didirikan oleh kolektif pemuda Bandung untuk memperpendek rantai distribusi petani kopi Jawa Barat agar nilai tambah kembali ke desa.',
                'address' => 'Jl. Cihapit Dalam No. 14, Bandung',
                'latitude' => -6.906120,
                'longitude' => 107.624910,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp22.000 - Rp55.000',
                'cover_image' => 'images/cover-hiddengem.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'V60 Arabika Puntang Honey', 'price' => 32000, 'description' => 'Catatan rasa gula aren, jeruk garut, dan cokelat hitam.', 'is_signature' => true],
                    ['name' => 'Kopi Susu Kapulaga Gula Kawung', 'price' => 26000, 'description' => 'Espresso house blend dengan infusi kapulaga dan gula kawung.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner2,
                'category' => 'wisata-alam',
                'region' => 'yogyakarta',
                'name' => 'Curug Banyunibo & Lembah Menoreh',
                'slug' => 'curug-banyunibo-lembah-menoreh',
                'business_type' => Business::TYPE_TOURISM,
                'is_hidden_gem' => true,
                'is_featured' => false,
                'short_description' => 'Air terjun berundak jernih di balik perbukitan hijau Menoreh yang tenang.',
                'description' => 'Dikelola oleh Kelompok Sadar Wisata warga setempat, Curug Banyunibo menawarkan jalur trekking ringan melewati kebun cengkeh, kolam alami jernih, dan saung jamu tradisional.',
                'local_story' => 'Warga menjaga kelestarian mata air melalui aturan bebas plastik sekali pakai dan penanaman bambu penahan tebing.',
                'address' => 'Dusun Nglinggo Barat, Samigaluh, Kulon Progo, DI Yogyakarta',
                'latitude' => -7.648910,
                'longitude' => 110.143200,
                'whatsapp' => '081345678901',
                'price_range' => 'Rp10.000 - Rp35.000',
                'cover_image' => 'images/cover-hiddengem.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Tiket Masuk & Panduan Jalur Alam', 'price' => 15000, 'description' => 'Sudah termasuk asuransi wisata desa dan teh sereh hangat.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner2,
                'category' => 'desa-budaya',
                'region' => 'ubud-gianyar',
                'name' => 'Taman Subak & Keramik Keliki',
                'slug' => 'taman-subak-keramik-keliki',
                'business_type' => Business::TYPE_TOURISM,
                'is_hidden_gem' => true,
                'is_featured' => false,
                'short_description' => 'Desa seni lukis miniatur dan studio keramik tanah liat di tepi sawah terasering.',
                'description' => 'Pengalaman menyusuri pematang subak berusia ratusan tahun sekaligus belajar teknik lukis tradisional Keliki dan pembuatan gerabah bakar bersama keluarga seniman.',
                'local_story' => 'Tradisi lukis Keliki diwariskan lintas generasi di atas kertas maupun kanvas dengan tinta Cina dan pewarna alami.',
                'address' => 'Banjar Keliki, Tegallalang, Gianyar, Bali',
                'latitude' => -8.458100,
                'longitude' => 115.268300,
                'whatsapp' => '081345678901',
                'price_range' => 'Rp40.000 - Rp250.000',
                'cover_image' => 'images/cover-wisata.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Kelas Keramik & Tur Subak 3 Jam', 'price' => 185000, 'description' => 'Termasuk bahan tanah liat, pembakaran, dan kudapan klepon Bali.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner1,
                'category' => 'kriya-batik',
                'region' => 'bukittinggi',
                'name' => 'Rumah Tenun Pandai Sikek Bundo',
                'slug' => 'rumah-tenun-pandai-sikek-bundo',
                'business_type' => Business::TYPE_UMKM,
                'is_hidden_gem' => false,
                'is_featured' => true,
                'short_description' => 'Songket tenun tangan benang emas khas Minangkabau di kaki Gunung Singgalang.',
                'description' => 'Menampilkan alat tenun bukan mesin (ATBM) tradisional yang menghasilkan songket balapak, selendang suji cair, dan kain adat bermotif pucuk rebung.',
                'local_story' => 'Setiap motif pucuk rebung melambangkan keteguhan hati dan harapan bertumbuh bagi masyarakat Nagari Pandai Sikek.',
                'address' => 'Jorong Koto Tinggi, Pandai Sikek, dekat Bukittinggi',
                'latitude' => -0.371200,
                'longitude' => 100.371500,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp250.000 - Rp3.200.000',
                'cover_image' => 'images/cover-umkm.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Selendang Songket Pucuk Rebung', 'price' => 450000, 'description' => 'Tenun tangan benang katun dan benang emas halus.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner1,
                'category' => 'ekonomi-kreatif',
                'region' => 'bandung',
                'name' => 'Studio Bambu & Rotan Priangan',
                'slug' => 'studio-bambu-rotan-priangan',
                'business_type' => Business::TYPE_CREATIVE,
                'is_hidden_gem' => false,
                'is_featured' => false,
                'short_description' => 'Produk lampu anyam, furnitur ringkas, dan peralatan makan bambu berdesain kontemporer.',
                'description' => 'Memadukan keahlian anyaman bambu tradisional Tasikmalaya dan Garut dengan desain interior modern yang fungsional dan ramah lingkungan.',
                'local_story' => 'Menggunakan bambu apus dan bambu hitam yang diawetkan dengan metode rendam alami tanpa bahan kimia keras.',
                'address' => 'Jl. Dago Pojok No. 27, Bandung',
                'latitude' => -6.878400,
                'longitude' => 107.613200,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp65.000 - Rp680.000',
                'cover_image' => 'images/cover-umkm.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Kap Lampu Anyam Nusantara', 'price' => 240000, 'description' => 'Diameter 35 cm dengan anyaman kepang ganda.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner2,
                'category' => 'wisata-alam',
                'region' => 'lombok-tengah',
                'name' => 'Bukit Merese & Kampung Tenun Sade',
                'slug' => 'bukit-merese-kampung-tenun-sade',
                'business_type' => Business::TYPE_TOURISM,
                'is_hidden_gem' => true,
                'is_featured' => false,
                'short_description' => 'Panorama sabana samudra Hindia dan warisan rumah lumbung suku Sasak.',
                'description' => 'Perjalanan menyusuri garis pantai selatan Lombok dengan pemandu lokal Sasak serta kunjungan ke pengrajin tenun ikat tradisional Dusun Sade.',
                'local_story' => 'Masyarakat Sasak melestarikan lantai tanah liat dan atap alang-alang yang sejuk alami di tengah terik pesisir.',
                'address' => 'Rembitan, Pujut, Lombok Tengah, NTB',
                'latitude' => -8.838900,
                'longitude' => 116.292100,
                'whatsapp' => '081345678901',
                'price_range' => 'Rp25.000 - Rp350.000',
                'cover_image' => 'images/cover-hiddengem.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Kain Tenun Subahnale Sasak', 'price' => 320000, 'description' => 'Tenun ikat kapas pintal tangan dengan motif khas Sasak.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner1,
                'category' => 'kuliner-tradisional',
                'region' => 'surakarta',
                'name' => 'Serabi Notosuman Dapur Mbak Ayu',
                'slug' => 'serabi-notosuman-dapur-mbak-ayu',
                'business_type' => Business::TYPE_CULINARY,
                'is_hidden_gem' => false,
                'is_featured' => false,
                'short_description' => 'Serabi santan hangat bertepi renyah dengan taburan nangka dan cokelat klasik.',
                'description' => 'Dipanggang di atas wajan tanah liat kecil menggunakan bara arang kayu, menghasilkan aroma santan gurih dan pinggiran berenda yang renyah.',
                'local_story' => 'Resep turun-temurun keluarga sejak dekade 1980-an yang selalu menggunakan santan perasan pertama.',
                'address' => 'Jl. Moh. Yamin No. 31, Serengan, Surakarta',
                'latitude' => -7.578910,
                'longitude' => 110.819510,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp25.000 - Rp50.000',
                'cover_image' => 'images/cover-kuliner.svg',
                'status' => Business::STATUS_APPROVED,
                'promoted' => false,
                'products' => [
                    ['name' => 'Kotak Serabi Ori & Nangka (Isi 10)', 'price' => 36000, 'description' => 'Perpaduan serabi polos santan dan potongan nangka harum.', 'is_signature' => true],
                ],
            ],
            [
                'owner' => $owner1,
                'category' => 'ekonomi-kreatif',
                'region' => 'yogyakarta',
                'name' => 'Gerabah & Terakota Kasongan Atelier',
                'slug' => 'gerabah-terakota-kasongan-atelier',
                'business_type' => Business::TYPE_CREATIVE,
                'is_hidden_gem' => false,
                'is_featured' => false,
                'short_description' => 'Atelier tembikar Kasongan dengan pendekatan desain minimalis dan glasir abu vulkanik.',
                'description' => 'Menghadirkan cangkir kopi, vas bunga, dan piring saji terakota buatan tangan perajin Kasongan dengan sentuhan glasir alami abu Merapi.',
                'local_story' => 'Kolaborasi antara perajin senior Kasongan dan desainer keramik muda Yogyakarta.',
                'address' => 'Desa Wisata Kasongan, Bangunjiwo, Bantul, DI Yogyakarta',
                'latitude' => -7.845310,
                'longitude' => 110.335800,
                'whatsapp' => '081234567890',
                'price_range' => 'Rp45.000 - Rp420.000',
                'cover_image' => 'images/cover-umkm.svg',
                'status' => Business::STATUS_PENDING,
                'promoted' => false,
                'products' => [
                    ['name' => 'Set Cangkir Terakota Merapi', 'price' => 125000, 'description' => 'Dua cangkir dan tatakan berbahan tanah liat glasir abu.', 'is_signature' => true],
                ],
            ],
        ];

        $createdBusinesses = [];
        foreach ($businessesSeed as $idx => $item) {
            $business = Business::query()->firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $item['owner']->id,
                    'category_id' => $categories[$item['category']]->id,
                    'region_id' => $regions[$item['region']]->id,
                    'name' => $item['name'],
                    'business_type' => $item['business_type'],
                    'is_hidden_gem' => $item['is_hidden_gem'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'local_story' => $item['local_story'],
                    'address' => $item['address'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'whatsapp' => $item['whatsapp'],
                    'price_range' => $item['price_range'],
                    'cover_image' => $item['cover_image'],
                    'status' => $item['status'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                    'views_count' => 120 + ($idx * 37),
                    'verified_at' => $item['status'] === Business::STATUS_APPROVED ? now()->subDays(15 - $idx) : null,
                    'verified_by' => $item['status'] === Business::STATUS_APPROVED ? $admin->id : null,
                ]
            );

            $createdBusinesses[] = $business;

            // Operating hours (Senin-Minggu)
            if ($business->operatingHours()->count() === 0) {
                for ($day = 1; $day <= 7; $day++) {
                    BusinessOperatingHour::query()->create([
                        'business_id' => $business->id,
                        'day_of_week' => $day,
                        'open_time' => $day === 7 ? '09:00:00' : '08:00:00',
                        'close_time' => $day >= 6 ? '21:00:00' : '20:00:00',
                        'is_closed' => false,
                    ]);
                }
            }

            // Photos
            if ($business->photos()->count() === 0) {
                BusinessPhoto::query()->create([
                    'business_id' => $business->id,
                    'path' => $item['cover_image'],
                    'caption' => 'Suasana utama ' . $item['name'],
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
                BusinessPhoto::query()->create([
                    'business_id' => $business->id,
                    'path' => 'images/placeholder-heritage.svg',
                    'caption' => 'Detail produk dan warisan lokal',
                    'is_primary' => false,
                    'sort_order' => 2,
                ]);
            }

            // Products
            if ($business->products()->count() === 0) {
                foreach ($item['products'] as $pIdx => $prod) {
                    BusinessProduct::query()->create([
                        'business_id' => $business->id,
                        'name' => $prod['name'],
                        'description' => $prod['description'],
                        'price' => $prod['price'],
                        'is_available' => true,
                        'is_signature' => $prod['is_signature'],
                        'sort_order' => $pIdx + 1,
                    ]);
                }
            }

            // Active Promotions & Transactions for promoted demo businesses
            if ($item['promoted'] && $business->promotions()->count() === 0) {
                $tx = Transaction::query()->create([
                    'order_id' => 'RANUSA-SEED-' . strtoupper(Str::random(6)) . '-' . $business->id,
                    'user_id' => $item['owner']->id,
                    'business_id' => $business->id,
                    'promotion_package_id' => $pkgStarter->id,
                    'amount' => $pkgStarter->price,
                    'payment_gateway' => $idx === 0 ? Transaction::GATEWAY_MIDTRANS_QRIS : Transaction::GATEWAY_SIMULATION,
                    'is_simulation' => $idx !== 0,
                    'payment_method' => 'qris',
                    'status' => Transaction::STATUS_PAID,
                    'paid_at' => now()->subDays(5),
                    'expired_at' => now()->addDay(),
                ]);

                Promotion::query()->create([
                    'business_id' => $business->id,
                    'user_id' => $item['owner']->id,
                    'promotion_package_id' => $pkgStarter->id,
                    'transaction_id' => $tx->id,
                    'title' => $item['promo_title'],
                    'promo_badge' => 'Sponsored',
                    'discount_text' => $item['promo_discount'],
                    'promo_description' => 'Penawaran khusus pengunjung RANUSA selama periode promosi aktif.',
                    'terms_conditions' => 'Tunjukkan halaman usaha RANUSA ini kepada pengelola di lokasi.',
                    'is_featured' => true,
                    'is_spotlight' => true,
                    'status' => Promotion::STATUS_ACTIVE,
                    'starts_at' => now()->subDays(5),
                    'ends_at' => now()->addDays(25),
                ]);
            }

            // Seed views and clicks over last 14 days for real DB charts
            if ($business->status === Business::STATUS_APPROVED && $business->views()->count() === 0) {
                for ($d = 0; $d < 10; $d++) {
                    $date = now()->subDays($d)->toDateString();
                    $dailyViews = random_int(3, 9);
                    for ($v = 0; $v < $dailyViews; $v++) {
                        BusinessView::query()->create([
                            'business_id' => $business->id,
                            'viewed_date' => $date,
                            'created_at' => now()->subDays($d),
                        ]);
                    }
                    if ($d % 2 === 0) {
                        BusinessClick::query()->create([
                            'business_id' => $business->id,
                            'click_type' => BusinessClick::TYPE_WHATSAPP,
                            'clicked_date' => $date,
                            'created_at' => now()->subDays($d),
                        ]);
                        BusinessClick::query()->create([
                            'business_id' => $business->id,
                            'click_type' => BusinessClick::TYPE_LOCATION,
                            'clicked_date' => $date,
                            'created_at' => now()->subDays($d),
                        ]);
                    }
                }
            }
        }

        // 6. Reviews & Replies
        foreach (array_slice($createdBusinesses, 0, 7) as $idx => $business) {
            if ($business->reviews()->count() === 0) {
                $r1 = Review::query()->create([
                    'user_id' => $user1->id,
                    'business_id' => $business->id,
                    'rating' => 5,
                    'title' => 'Pengalaman lokal yang sangat berkesan',
                    'comment' => 'Suasana hangat, pelayanan ramah, dan kualitas produknya terasa sangat autentik khas daerah.',
                    'status' => Review::STATUS_PUBLISHED,
                ]);

                Review::query()->create([
                    'user_id' => $user2->id,
                    'business_id' => $business->id,
                    'rating' => $idx % 2 === 0 ? 5 : 4,
                    'title' => 'Layak direkomendasikan',
                    'comment' => 'Lokasi mudah ditemukan lewat peta RANUSA dan cerita di balik usahanya sangat menginspirasi.',
                    'status' => Review::STATUS_PUBLISHED,
                ]);

                if ($idx < 3) {
                    ReviewReply::query()->create([
                        'review_id' => $r1->id,
                        'user_id' => $business->user_id,
                        'reply' => 'Terima kasih banyak atas kunjungannya! Kami selalu menjaga keaslian cita rasa dan kualitas layanan bagi sahabat RANUSA.',
                    ]);
                }

                $business->recalculateRating();
            }
        }

        // 7. Bookmarks
        foreach (array_slice($createdBusinesses, 0, 4) as $business) {
            Bookmark::query()->firstOrCreate([
                'user_id' => $user1->id,
                'business_id' => $business->id,
            ]);
        }

        // 8. Submissions + History
        if (Submission::query()->count() === 0) {
            $sub1 = Submission::query()->create([
                'user_id' => $user1->id,
                'category_id' => $categories['wisata-alam']->id,
                'region_id' => $regions['lombok-tengah']->id,
                'title' => 'Air Terjun Benang Kelambu Tersembunyi',
                'slug' => 'air-terjun-benang-kelambu-tersembunyi',
                'business_type' => Business::TYPE_TOURISM,
                'is_hidden_gem' => true,
                'description' => 'Air terjun bertirai alami yang keluar dari celah tebing berlumut hijau di kaki Gunung Rinjani.',
                'local_story' => 'Masyarakat adat setempat menjaga hutan lindung di hulu sungai agar debit air tetap jernih sepanjang tahun.',
                'address' => 'Desa Aik Berik, Batukliang Utara, Lombok Tengah',
                'latitude' => -8.532100,
                'longitude' => 116.337200,
                'contact_whatsapp' => '081567890123',
                'cover_image' => 'images/cover-hiddengem.svg',
                'status' => Submission::STATUS_PENDING,
            ]);

            SubmissionHistory::query()->create([
                'submission_id' => $sub1->id,
                'actor_id' => $user1->id,
                'from_status' => null,
                'to_status' => Submission::STATUS_PENDING,
                'note' => 'Pengajuan potensi daerah baru dikirim oleh kontributor.',
            ]);

            $sub2 = Submission::query()->create([
                'user_id' => $user2->id,
                'category_id' => $categories['kuliner-tradisional']->id,
                'region_id' => $regions['bukittinggi']->id,
                'title' => 'Lapau Kopi Kawa Daun Nagari',
                'slug' => 'lapau-kopi-kawa-daun-nagari',
                'business_type' => Business::TYPE_CULINARY,
                'is_hidden_gem' => true,
                'description' => 'Minuman seduhan daun kopi sangrai yang disajikan dalam tempurung kelapa dengan gorengan hangat.',
                'local_story' => 'Tradisi kawa daun lahir dari kearifan masyarakat Minang pada masa lampau yang tetap lestari hingga kini.',
                'address' => 'Jl. Raya Tabek Patah, Tanah Datar dekat Bukittinggi',
                'latitude' => -0.351000,
                'longitude' => 100.491000,
                'contact_whatsapp' => '081678901234',
                'cover_image' => 'images/cover-kuliner.svg',
                'status' => Submission::STATUS_UNDER_REVIEW,
                'admin_notes' => 'Sedang memverifikasi titik koordinat dan kontak pengelola.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDay(),
            ]);

            SubmissionHistory::query()->create([
                'submission_id' => $sub2->id,
                'actor_id' => $user2->id,
                'from_status' => null,
                'to_status' => Submission::STATUS_PENDING,
                'note' => 'Pengajuan dikirim.',
            ]);

            SubmissionHistory::query()->create([
                'submission_id' => $sub2->id,
                'actor_id' => $admin->id,
                'from_status' => Submission::STATUS_PENDING,
                'to_status' => Submission::STATUS_UNDER_REVIEW,
                'note' => 'Sedang memverifikasi titik koordinat dan kontak pengelola.',
            ]);
        }

        // 9. Site Settings
        SiteSetting::setValue('site_name', 'RANUSA', 'general', 'text', 'Nama Platform');
        SiteSetting::setValue('site_tagline', 'Jelajahi Ragam Potensi Lokal & Warisan Nusantara', 'general', 'text', 'Tagline Platform');
        SiteSetting::setValue('hero_title', 'Menemukan Jiwa Nusantara dalam Setiap Karya Lokal', 'homepage', 'text', 'Judul Hero Homepage');
        SiteSetting::setValue('hero_subtitle', 'Kurasi terpercaya UMKM daerah, kuliner tradisional, destinasi wisata, dan hidden gems Indonesia dari Sabang sampai Merauke.', 'homepage', 'textarea', 'Subjudul Hero Homepage');
        SiteSetting::setValue('contact_email', 'halo@ranusa.id', 'general', 'text', 'Email Kontak');
        SiteSetting::setValue('contact_whatsapp', '6289504005464', 'general', 'text', 'WhatsApp Resmi');
    }
}
