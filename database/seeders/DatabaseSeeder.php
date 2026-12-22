<?php

namespace Database\Seeders;

use App\Models\Carousel;
use App\Models\Category;
use App\Models\Document;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\NavMenu;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for LPPM (Lembaga Penelitian dan Pengabdian kepada Masyarakat) STIKES Panti Waluya Malang.
     */
    public function run(): void
    {
        // 1. Create Super Admin and Division Admins
        User::updateOrCreate(
            ['email' => 'it@pantiwaluya.ac.id'],
            [
                'name' => 'Super Admin (IT)',
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'lppm@pantiwaluya.ac.id'],
            [
                'name' => 'Admin LPPM',
                'role' => 'division_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'divisi@pantiwaluya.ac.id'],
            [
                'name' => 'Admin Divisi (LPPM)',
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@pantiwaluya.ac.id'],
            [
                'name' => 'Super Admin Utama',
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'berita@pantiwaluya.ac.id'],
            [
                'name' => 'Admin Konten LPPM',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. LPPM Division Settings
        $defaultSettings = [
            // Identitas Divisi
            'division_type' => 'lembaga',
            'division_name' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)',
            'division_short_name' => 'LPPM STIKES Panti Waluya Malang',
            'division_acronym' => 'LPPM',
            'division_tagline' => 'Mendorong Riset Kesehatan Inovatif & Pengabdian Masyarakat Berkarakter Kasih',
            'parent_institution' => 'STIKES Panti Waluya Malang',
            'division_icon' => 'fa-solid fa-microscope',

            // Visual & Branding
            'theme_primary_color' => '#0e7490', // Cyan 700
            'theme_secondary_color' => '#0369a1', // Sky 700
            'theme_accent_color' => '#d97706', // Amber 600
            'logo_url' => '/storage/logos/logo-square.png',
            'organization_chart_image' => '',
            'organization_display_mode' => 'members_only',
            'hero_banner_title' => 'Selamat Datang di Website LPPM STIKES Panti Waluya Malang',
            'hero_banner_subtitle' => 'Pusat koordinasi penelitian kesehatan, pengabdian kepada masyarakat, Komite Etik Penelitian Kesehatan (KEPK), Sentra HKI, dan publikasi ilmiah bereputasi.',

            // Tentang & Visi Misi
            'about_title' => 'Tentang LPPM STIKES Panti Waluya Malang',
            'about_description' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) STIKES Panti Waluya Malang merupakan unit kerja yang bertugas merencanakan, mengoordinasikan, memfasilitasi, memantau, dan mengevaluasi pelaksanaan kegiatan penelitian serta pengabdian kepada masyarakat. LPPM juga menaungi Komite Etik Penelitian Kesehatan (KEPK), Sentra Hak Kekayaan Intelektual (HKI), dan pengelolaan jurnal ilmiah institusi.',
            'vision' => 'Menjadi pusat penelitian kesehatan dan pengabdian kepada masyarakat yang unggul, inovatif, berbasis bukti ilmiah, dan berkarakter kasih di tingkat nasional maupun internasional pada tahun 2030.',
            'mission' => "1. Menyelenggarakan penelitian kesehatan yang berkualitas, etis, dan berorientasi pada inovasi klinis, keperawatan, farmasi bahan alam, serta manajemen informasi kesehatan.\n2. Melaksanakan pengabdian kepada masyarakat berbasis hasil penelitian (evidence-based) untuk meningkatkan derajat kesehatan masyarakat.\n3. Memfasilitasi publikasi ilmiah pada jurnal nasional terakreditasi SINTA, jurnal internasional bereputasi (Scopus/WoS), serta perolehan Hak Kekayaan Intelektual (HKI).\n4. Menyelenggarakan layanan kaji etik penelitian kesehatan melalui Komite Etik Penelitian Kesehatan (KEPK) secara profesional dan akuntabel.\n5. Memperluas jejaring kemitraan riset dan pengabdian dengan rumah sakit, fasilitas kesehatan, pemerintah daerah, industri, dan perguruan tinggi mitra.",

            // Kontak & Lokasi
            'contact_email' => 'lppm@pantiwaluya.ac.id',
            'contact_phone' => '0341-369003',
            'contact_whatsapp' => '6281234567890',
            'enable_whatsapp_floating' => '1',
            'whatsapp_floating_message' => 'Halo LPPM STIKES Panti Waluya Malang, saya ingin berkonsultasi terkait hibah penelitian, pengabdian masyarakat, kaji etik (KEPK), atau HKI.',
            'contact_room' => 'Kantor LPPM, Gedung Rektorat Lt. 2 STIKES Panti Waluya Malang',
            'contact_address' => 'Jalan Yulius Usman No. 62, Kasin, Kec. Klojen, Kota Malang, Jawa Timur 65117',
            'operating_hours' => 'Senin - Jumat: 07:30 – 16:00 WIB',
            'google_maps_embed' => 'https://maps.google.com/maps?q=akper%20panti%20waluya&t=m&z=17&output=embed&iwloc=near',

            // Media Sosial & Website
            'social_instagram' => 'https://instagram.com/stikespantiwaluyamalang',
            'social_facebook' => 'https://facebook.com/stikespantiwaluyamalang',
            'social_youtube' => 'https://youtube.com/@stikespantiwaluya',
            'social_website' => 'https://lppm.stikespantiwaluya.ac.id',

            // Box Informasi Beranda
            'info_box_title' => 'Layanan Riset, KEPK & HKI Terpadu',
            'info_box_description' => 'Akses panduan pengajuan hibah internal & eksternal, permohonan kaji etik penelitian (Ethical Clearance), pendaftaran HKI, dan insentif publikasi ilmiah bagi dosen serta mahasiswa.',
            'info_box_btn1_text' => 'Layanan LPPM',
            'info_box_btn1_url' => '/layanan',
            'info_box_btn2_text' => 'Hubungi LPPM',
            'info_box_btn2_url' => '/kontak',

            // Statistik Beranda
            'stat_1_number' => '135+',
            'stat_1_label' => 'Publikasi Ilmiah SINTA & Scopus',
            'stat_2_number' => '50+',
            'stat_2_label' => 'Program Pengmas Terlaksana',
            'stat_3_number' => '30+',
            'stat_3_label' => 'HKI & Paten Terdaftar',
            'stat_4_number' => '22',
            'stat_4_label' => 'Mitra Kerjasama Riset',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }

        // 3. Categories (Dokumen & Post)
        $catPenelitian = Category::updateOrCreate(
            ['slug' => 'dokumen-penelitian'],
            ['name' => 'Panduan & Dokumen Penelitian', 'type' => 'document', 'description' => 'RIP, buku panduan penelitian, SOP, dan template proposal/laporan penelitian']
        );
        $catPengmas = Category::updateOrCreate(
            ['slug' => 'dokumen-pengmas'],
            ['name' => 'Panduan Pengabdian Masyarakat', 'type' => 'document', 'description' => 'Renstra Pengmas, panduan hibah pengabdian, dan format pelaporan']
        );
        $catKepk = Category::updateOrCreate(
            ['slug' => 'dokumen-kepk'],
            ['name' => 'Komite Etik Penelitian (KEPK)', 'type' => 'document', 'description' => 'Pedoman operasional baku (POB), formulir kaji etik, dan surat kelayakan etik']
        );
        $catHki = Category::updateOrCreate(
            ['slug' => 'dokumen-hki-publikasi'],
            ['name' => 'Sentra HKI & Publikasi', 'type' => 'document', 'description' => 'Panduan pendaftaran hak cipta, paten, dan pedoman insentif publikasi ilmiah']
        );
        $catLaporan = Category::updateOrCreate(
            ['slug' => 'laporan-kinerja-lppm'],
            ['name' => 'Laporan Kinerja & Regulasi LPPM', 'type' => 'document', 'description' => 'Laporan tahunan kinerja riset, pengmas, dan regulasi terkait']
        );

        $catBeritaRiset = Category::updateOrCreate(
            ['slug' => 'berita-riset-pengmas'],
            ['name' => 'Berita Riset & Pengmas', 'type' => 'post', 'description' => 'Kabar kegiatan penelitian dosen-mahasiswa, pengabdian masyarakat, dan diseminasi hasil']
        );
        $catPengumumanLppm = Category::updateOrCreate(
            ['slug' => 'pengumuman-lppm'],
            ['name' => 'Pengumuman Hibah & LPPM', 'type' => 'post', 'description' => 'Pengumuman pembukaan hibah, jadwal KEPK, insentif jurnal, dan workshop']
        );

        // 4. Sample Posts (Berita & Pengumuman LPPM)
        Post::updateOrCreate(
            ['slug' => 'pembukaan-penerimaan-proposal-hibah-internal-penelitian-dan-pengmas-2026'],
            [
                'title' => 'Pembukaan Penerimaan Proposal Hibah Internal Penelitian dan Pengabdian Masyarakat Tahun 2026',
                'category_id' => $catPengumumanLppm->id,
                'user_id' => $admin->id,
                'type' => 'pengumuman',
                'summary' => 'LPPM STIKES Panti Waluya Malang mengundang seluruh dosen tetap untuk mengajukan proposal Hibah Internal Penelitian dan Pengabdian kepada Masyarakat.',
                'content' => '<p>Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) STIKES Panti Waluya Malang resmi membuka penerimaan proposal <strong>Hibah Internal Penelitian dan Pengabdian kepada Masyarakat Tahun Anggaran 2026</strong>.</p><p>Skema yang dibuka meliputi Penelitian Dasar Kesehatan, Penelitian Terapan Keperawatan & Farmasi Bahan Alam, Penelitian Rekam Medis Elektronik, serta Pengabdian kepada Masyarakat Berbasis Riset dan Desa Binaan. Panduan penyusunan proposal dan template dapat diunduh melalui menu Unduhan.</p>',
                'thumbnail' => '/storage/galleries/penerimaan-penganugerahan-kampus.jpg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'views_count' => 418,
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'jadwal-pengajuan-kaji-etik-penelitian-kesehatan-kepk-semester-genap'],
            [
                'title' => 'Jadwal Pengajuan Kaji Etik Penelitian Kesehatan (Ethical Clearance) KEPK Semester Genap',
                'category_id' => $catPengumumanLppm->id,
                'user_id' => $admin->id,
                'type' => 'pengumuman',
                'summary' => 'Informasi alur dan jadwal pengajuan protokol penelitian untuk mendapatkan surat lolos kaji etik (Ethical Clearance) dari KEPK STIKES Panti Waluya Malang.',
                'content' => '<p>Komite Etik Penelitian Kesehatan (KEPK) di bawah naungan LPPM STIKES Panti Waluya Malang melayani telaah etik protokol penelitian bagi dosen, mahasiswa tugas akhir, maupun peneliti eksternal.</p><p>Pengajuan protokol kaji etik dilakukan setiap hari kerja dengan melampirkan formulir pengajuan, protokol penelitian, lembar informasi responden (PSP), serta informed consent. Informasi lengkap tersedia pada halaman <a href="/halaman/komite-etik-kepk">Komite Etik (KEPK)</a>.</p>',
                'thumbnail' => '/storage/carousels/beranda-web-2.jpg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views_count' => 524,
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'pengabdian-masyarakat-edukasi-kesehatan-dan-skrining-penyakit-degeneratif'],
            [
                'title' => 'Tim Pengmas STIKES Panti Waluya Malang Gelar Edukasi Kesehatan & Skrining Penyakit Degeneratif',
                'category_id' => $catBeritaRiset->id,
                'user_id' => $admin->id,
                'type' => 'berita',
                'summary' => 'Dosen dan mahasiswa lintas program studi berkolaborasi melaksanakan pengabdian masyarakat berupa pemeriksaan kesehatan gratis dan edukasi DAGUSIBU.',
                'content' => '<p>Sebagai implementasi tridharma perguruan tinggi yang berkarakter kasih, tim dosen dan mahasiswa STIKES Panti Waluya Malang di bawah koordinasi LPPM melaksanakan program <strong>Pengabdian kepada Masyarakat</strong> di wilayah mitra Kota Malang.</p><p>Kegiatan meliputi pemeriksaan tekanan darah, kadar gula darah, konseling gizi lansia, edukasi penggunaan obat secara bijak (DAGUSIBU), serta pendampingan kader kesehatan setempat untuk pencegahan penyakit tidak menular.</p>',
                'thumbnail' => '/storage/galleries/prestasi.jpg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(9),
                'views_count' => 365,
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'fasilitasi-pendaftaran-hki-dan-insentif-publikasi-jurnal-sinta-scopus'],
            [
                'title' => 'Fasilitasi Pendaftaran Hak Cipta (HKI) dan Insentif Publikasi Jurnal Terakreditasi SINTA & Scopus',
                'category_id' => $catBeritaRiset->id,
                'user_id' => $admin->id,
                'type' => 'berita',
                'summary' => 'Sentra HKI LPPM terus mendorong hilirisasi luaran penelitian dosen dan mahasiswa melalui pendaftaran hak cipta modul, aplikasi, dan produk inovasi herbal.',
                'content' => '<p>LPPM STIKES Panti Waluya Malang melalui Sentra HKI memberikan fasilitas pendampingan pendaftaran Hak Cipta atas karya tulis ilmiah, buku ajar, modul praktikum, video edukasi kesehatan, serta perangkat lunak sistem informasi kesehatan.</p><p>Selain itu, institusi juga menyediakan program insentif bagi dosen yang berhasil mempublikasikan artikel pada jurnal nasional terakreditasi SINTA maupun jurnal internasional bereputasi terindeks Scopus dan Web of Science.</p>',
                'thumbnail' => '/storage/galleries/sertifikat-anugrah-ristekdikti18.jpg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'views_count' => 290,
            ]
        );

        // 5. LPPM Services (Layanan Penelitian, Pengmas, KEPK & HKI)
        Service::updateOrCreate(
            ['slug' => 'pengajuan-hibah-penelitian'],
            [
                'title' => 'Pengajuan Hibah Penelitian',
                'icon' => 'fa-solid fa-flask',
                'summary' => 'Fasilitasi pengusulan, review, monitoring, dan pelaporan hibah penelitian internal institusi maupun hibah eksternal (BIMA/DRTPM).',
                'description' => 'LPPM mengelola siklus pendanaan penelitian mulai dari sosialisasi skema hibah, klinik penyusunan proposal, seleksi reviewer internal, penandatanganan kontrak penelitian, monitoring kemajuan, hingga diseminasi luaran.',
                'requirements' => "1. Dosen tetap ber-NIDN / NIDK STIKES Panti Waluya Malang\n2. Proposal sesuai template Panduan Penelitian terbaru\n3. Melibatkan mahasiswa sebagai anggota tim peneliti\n4. Bebas tanggungan laporan penelitian periode sebelumnya",
                'procedure' => "1. Unduh panduan dan template proposal penelitian.\n2. Unggah proposal pada portal/formulir pengajuan LPPM.\n3. Proses desk evaluation dan seminar proposal oleh reviewer.\n4. Penetapan penerima hibah dan penandatanganan kontrak.\n5. Pelaksanaan riset, monev kemajuan, dan unggah laporan akhir beserta luaran.",
                'download_form_link' => '/halaman/penelitian',
                'order_index' => 1,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'pengajuan-pengabdian-masyarakat'],
            [
                'title' => 'Pengajuan Pengabdian Masyarakat',
                'icon' => 'fa-solid fa-hands-holding-circle',
                'summary' => 'Layanan pengusulan program pengabdian masyarakat berbasis hasil riset, kemitraan desa binaan, dan pemberdayaan komunitas.',
                'description' => 'Memfasilitasi dosen dan mahasiswa dalam merancang dan melaksanakan program pengabdian kepada masyarakat yang berdampak nyata bagi peningkatan kesehatan dan kesejahteraan mitra sasaran.',
                'requirements' => "1. Proposal pengabdian masyarakat sesuai format LPPM\n2. Surat kesediaan mitra / lokasi sasaran pengabdian\n3. Rencana luaran wajib (artikel pengmas/berita media/HKI)",
                'procedure' => "1. Koordinasi rencana kegiatan bersama mitra sasaran.\n2. Penyusunan dan pengajuan proposal pengmas ke LPPM.\n3. Review kelayakan program dan anggaran.\n4. Pelaksanaan kegiatan di lapangan bersama mahasiswa.\n5. Pelaporan akhir, dokumentasi, dan publikasi luaran.",
                'download_form_link' => '/halaman/pengabdian-masyarakat',
                'order_index' => 2,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'layanan-kaji-etik-kepk'],
            [
                'title' => 'Layanan Kaji Etik Penelitian (KEPK)',
                'icon' => 'fa-solid fa-shield-heart',
                'summary' => 'Telaah etik protokol penelitian kesehatan untuk penerbitan Surat Lolos Kaji Etik (Ethical Clearance) bagi peneliti internal & eksternal.',
                'description' => 'Komite Etik Penelitian Kesehatan (KEPK) STIKES Panti Waluya Malang menjamin bahwa setiap penelitian yang melibatkan subjek manusia atau hewan coba mematuhi prinsip etik (respect for persons, beneficence, non-maleficence, dan justice).',
                'requirements' => "1. Formulir Pengajuan Kaji Etik yang telah ditandatangani\n2. Protokol penelitian lengkap beserta instrumen penelitian\n3. Penjelasan Sebelum Persetujuan (PSP) dan Informed Consent\n4. Surat pengantar institusi / pembimbing (untuk mahasiswa)",
                'procedure' => "1. Peneliti melengkapi berkas protokol dan formulir KEPK.\n2. Pengajuan berkas secara daring/luring ke sekretariat KEPK LPPM.\n3. Skrining kelengkapan administrasi dan penentuan kategori telaah (Exempt/Expedited/Full Board).\n4. Proses telaah oleh tim penelaah etik dan penyampaian catatan perbaikan (jika ada).\n5. Penerbitan sertifikat Ethical Clearance (EC).",
                'download_form_link' => '/halaman/komite-etik-kepk',
                'order_index' => 3,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'fasilitasi-sentra-hki'],
            [
                'title' => 'Fasilitasi Sentra HKI & Hak Cipta',
                'icon' => 'fa-solid fa-copyright',
                'summary' => 'Pendampingan pendaftaran Hak Cipta, Paten Sederhana, dan Desain Industri ke DJKI Kemenkumham bagi dosen dan mahasiswa.',
                'description' => 'Sentra HKI LPPM membantu melindungi kekayaan intelektual hasil penelitian dan pengabdian masyarakat sivitas akademika agar memiliki nilai hukum dan potensi hilirisasi.',
                'requirements' => "1. Naskah/karya cipta (buku, modul, aplikasi, video, atau produk)\n2. Surat Pernyataan Hak Cipta dan Surat Pengalihan Hak (jika diperlukan)\n3. KTP seluruh pencipta dan formulir biodata pencipta",
                'procedure' => "1. Pengusul menyerahkan draf karya dan kelengkapan berkas ke Sentra HKI LPPM.\n2. Verifikasi orisinalitas dan kelengkapan dokumen oleh tim Sentra HKI.\n3. Proses pendaftaran melalui sistem e-HakCipta DJKI.\n4. Penyerahan sertifikat resmi HKI kepada pengusul dan arsip institusi.",
                'download_form_link' => '/halaman/sentra-hki-publikasi',
                'order_index' => 4,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'pendampingan-publikasi-jurnal'],
            [
                'title' => 'Publikasi Ilmiah & Insentif Jurnal',
                'icon' => 'fa-solid fa-book-journal-whills',
                'summary' => 'Klinik manuskrip, cek similarity, pengelolaan jurnal ilmiah kampus, serta pengajuan klaim insentif publikasi SINTA & Scopus.',
                'description' => 'LPPM mendampingi dosen dan mahasiswa dalam meningkatkan kualitas naskah ilmiah sebelum submit ke jurnal nasional terakreditasi maupun jurnal internasional bereputasi, sekaligus memproses insentif publikasi.',
                'requirements' => "1. Artikel ilmiah yang telah terbit (LoA / Published PDF & URL)\n2. Bukti indeksasi jurnal (SINTA / Scopus / WoS)\n3. Surat pengajuan insentif publikasi sesuai ketentuan LPPM",
                'procedure' => "1. Penulis melampirkan bukti terbit artikel dan halaman indeksasi jurnal.\n2. Verifikasi oleh Koordinator Bidang Publikasi Ilmiah LPPM.\n3. Persetujuan pimpinan institusi dan pencairan insentif publikasi.",
                'download_form_link' => '/halaman/sentra-hki-publikasi',
                'order_index' => 5,
                'is_active' => true,
            ]
        );

        // 6. LPPM Team Members
        $team = [
            [
                'name' => 'Kepala LPPM STIKES Panti Waluya',
                'title_degree' => 'M.Kep. / M.Kes.',
                'identifier' => 'Kepala LPPM',
                'position' => 'Kepala Lembaga Penelitian dan Pengabdian kepada Masyarakat',
                'photo' => null,
                'bio' => 'Memimpin, mengoordinasikan, dan mengarahkan kebijakan strategis penelitian, pengabdian masyarakat, publikasi ilmiah, serta kemitraan riset di lingkungan STIKES Panti Waluya Malang.',
                'email' => 'lppm@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 1,
            ],
            [
                'name' => 'Sekretaris & Administrasi LPPM',
                'title_degree' => 'S.E. / S.Kom.',
                'identifier' => 'Sekretaris LPPM',
                'position' => 'Sekretaris dan Tata Usaha LPPM',
                'photo' => null,
                'bio' => 'Mengelola administrasi persuratan, pengarsipan proposal dan laporan penelitian/pengmas, serta layanan informasi harian di kantor LPPM.',
                'email' => 'lppm@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 2,
            ],
            [
                'name' => 'Koordinator Bidang Penelitian',
                'title_degree' => 'M.Kep. / M.Farm.',
                'identifier' => 'Bidang Penelitian',
                'position' => 'Koordinator Penelitian & Publikasi Ilmiah',
                'photo' => null,
                'bio' => 'Mengelola program hibah penelitian internal & eksternal (BIMA), pendampingan klinik proposal, monitoring evaluasi riset, serta publikasi jurnal ilmiah.',
                'email' => 'lppm@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 3,
            ],
            [
                'name' => 'Koordinator Bidang Pengabdian Masyarakat',
                'title_degree' => 'M.Kes.',
                'identifier' => 'Bidang Pengmas',
                'position' => 'Koordinator Pengabdian kepada Masyarakat',
                'photo' => null,
                'bio' => 'Mengelola program pengabdian masyarakat berbasis hasil riset, desa binaan, KKN tematik kesehatan, dan kemitraan pemberdayaan komunitas.',
                'email' => 'lppm@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 4,
            ],
            [
                'name' => 'Ketua Komite Etik (KEPK)',
                'title_degree' => 'M.Kep. / M.Biomed.',
                'identifier' => 'Ketua KEPK',
                'position' => 'Ketua Komite Etik Penelitian Kesehatan (KEPK)',
                'photo' => null,
                'bio' => 'Memimpin pelaksanaan telaah etik penelitian kesehatan dan penerbitan surat lolos kaji etik (Ethical Clearance) sesuai standar KEPPKN.',
                'email' => 'kepk@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 5,
            ],
            [
                'name' => 'Koordinator Sentra HKI & Inovasi',
                'title_degree' => 'M.Si. / M.T.',
                'identifier' => 'Sentra HKI',
                'position' => 'Koordinator Sentra HKI & Hilirisasi Produk',
                'photo' => null,
                'bio' => 'Memfasilitasi pendaftaran hak cipta, paten sederhana, serta mendorong hilirisasi produk inovasi kesehatan hasil karya dosen dan mahasiswa.',
                'email' => 'hki@pantiwaluya.ac.id',
                'phone' => '0341-369003',
                'order_index' => 6,
            ],
        ];

        foreach ($team as $m) {
            TeamMember::updateOrCreate(['name' => $m['name']], $m);
        }

        // 7. LPPM Events / Agenda
        Event::updateOrCreate(
            ['slug' => 'klinik-penyusunan-proposal-hibah-penelitian-dan-pengmas-2026'],
            [
                'title' => 'Sosialisasi & Klinik Penyusunan Proposal Hibah Penelitian dan Pengabdian Masyarakat',
                'location' => 'Aula STIKES Panti Waluya Malang & Zoom Meeting',
                'start_date' => now()->addDays(10)->setTime(9, 0),
                'end_date' => now()->addDays(10)->setTime(13, 0),
                'description' => 'Pendampingan teknis penyusunan proposal hibah internal dan eksternal (BIMA/DRTPM) bersama reviewer nasional untuk meningkatkan peluang lolos pendanaan.',
                'registration_link' => '/halaman/penelitian',
                'is_active' => true,
            ]
        );

        Event::updateOrCreate(
            ['slug' => 'workshop-penulisan-artikel-ilmiah-sinta-dan-scopus'],
            [
                'title' => 'Workshop Penulisan Artikel Ilmiah Bereputasi Scopus & Strategi Submit Jurnal SINTA',
                'location' => 'Ruang Seminar Lt. 2 STIKES Panti Waluya Malang',
                'start_date' => now()->addDays(21)->setTime(8, 30),
                'end_date' => now()->addDays(21)->setTime(15, 30),
                'description' => 'Pelatihan manajemen referensi, struktur manuskrip IMRAD, dan strategi menghindari predatory journal bagi dosen dan mahasiswa tingkat akhir.',
                'registration_link' => '/halaman/sentra-hki-publikasi',
                'is_active' => true,
            ]
        );

        Event::updateOrCreate(
            ['slug' => 'seminar-nasional-hasil-penelitian-dan-pengmas-kesehatan'],
            [
                'title' => 'Seminar Nasional Hasil Penelitian dan Pengabdian Masyarakat Kesehatan',
                'location' => 'Auditorium STIKES Panti Waluya Malang',
                'start_date' => now()->addDays(35)->setTime(8, 0),
                'end_date' => now()->addDays(35)->setTime(16, 0),
                'description' => 'Forum diseminasi hasil penelitian dan pengabdian masyarakat bidang keperawatan, farmasi bahan alam, dan manajemen informasi kesehatan.',
                'registration_link' => '/kontak',
                'is_active' => true,
            ]
        );

        // 8. LPPM Documents
        $documents = [
            [
                'title' => 'Rencana Induk Penelitian (RIP) STIKES Panti Waluya Malang',
                'category_id' => $catPenelitian->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Dokumen Resmi',
                'description' => 'Peta jalan (roadmap) dan arah kebijakan pengembangan penelitian institusi jangka menengah dan panjang.',
            ],
            [
                'title' => 'Buku Panduan Penelitian & Pengabdian Masyarakat (Edisi Terbaru)',
                'category_id' => $catPenelitian->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Dokumen Resmi',
                'description' => 'Pedoman teknis pengusulan, pelaksanaan, monitoring, evaluasi, serta luaran hibah penelitian dan pengmas.',
            ],
            [
                'title' => 'Template Proposal & Laporan Akhir Penelitian',
                'category_id' => $catPenelitian->id,
                'file_path' => '/unduhan',
                'file_type' => 'DOCX',
                'file_size' => 'Template',
                'description' => 'Format baku penyusunan proposal, laporan kemajuan, dan laporan akhir penelitian internal LPPM.',
            ],
            [
                'title' => 'Rencana Strategis (Renstra) Pengabdian kepada Masyarakat',
                'category_id' => $catPengmas->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Dokumen Resmi',
                'description' => 'Dokumen perencanaan strategis program pengabdian masyarakat dan desa binaan STIKES Panti Waluya Malang.',
            ],
            [
                'title' => 'Template Proposal & Laporan Pengabdian Masyarakat',
                'category_id' => $catPengmas->id,
                'file_path' => '/unduhan',
                'file_type' => 'DOCX',
                'file_size' => 'Template',
                'description' => 'Format usulan program pengabdian masyarakat dan surat pernyataan kesediaan mitra.',
            ],
            [
                'title' => 'Pedoman Operasional Baku (POB) & Formulir Kaji Etik KEPK',
                'category_id' => $catKepk->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF / DOCX',
                'file_size' => 'Paket Berkas',
                'description' => 'Kumpulan POB, formulir pendaftaran telaah etik, template protokol, dan contoh Informed Consent (PSP).',
            ],
            [
                'title' => 'Panduan Pendaftaran Hak Cipta & Paten (Sentra HKI)',
                'category_id' => $catHki->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Panduan',
                'description' => 'Prosedur pengajuan Hak Cipta, surat pernyataan keaslian karya, dan alur pendaftaran ke DJKI melalui LPPM.',
            ],
            [
                'title' => 'Pedoman Insentif Publikasi Jurnal Ilmiah & Buku Ajar',
                'category_id' => $catHki->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Pedoman',
                'description' => 'Ketentuan besaran dan syarat klaim insentif publikasi artikel pada jurnal SINTA, Scopus, dan penerbitan buku ber-ISBN.',
            ],
            [
                'title' => 'Laporan Kinerja Penelitian & Pengabdian Masyarakat Tahunan',
                'category_id' => $catLaporan->id,
                'file_path' => '/unduhan',
                'file_type' => 'PDF',
                'file_size' => 'Laporan',
                'description' => 'Rekapitulasi capaian kinerja riset, pengabdian masyarakat, publikasi, dan HKI sivitas akademika.',
            ],
        ];

        foreach ($documents as $doc) {
            Document::updateOrCreate(
                ['title' => $doc['title']],
                array_merge($doc, ['downloads_count' => rand(45, 320), 'is_published' => true])
            );
        }

        // 9. LPPM Photo Galleries
        $galleries = [
            [
                'title' => 'Gedung Kampus STIKES Panti Waluya Malang',
                'category' => 'Fasilitas',
                'image_path' => '/storage/galleries/gedung-skew.jpg',
                'caption' => 'Kampus STIKES Panti Waluya Malang di Jalan Yulius Usman No. 62 Malang, lokasi Kantor LPPM dan Pusat Riset.',
            ],
            [
                'title' => 'Penganugerahan Prestasi Kampus STIKES Panti Waluya Malang',
                'category' => 'Prestasi',
                'image_path' => '/storage/galleries/photo-penganugerahan-kampus.png',
                'caption' => 'Apresiasi capaian kinerja tridharma perguruan tinggi termasuk bidang penelitian dan pengabdian masyarakat.',
            ],
            [
                'title' => 'Piagam Penghargaan Kinerja Institusi',
                'category' => 'Penghargaan',
                'image_path' => '/storage/galleries/sertifikat-anugrah-ristekdikti18.jpg',
                'caption' => 'Penghargaan kinerja perguruan tinggi yang mendorong produktivitas riset dan inovasi kesehatan.',
            ],
            [
                'title' => 'Dokumentasi Prestasi Riset & Pengmas Civitas Akademika',
                'category' => 'Kegiatan',
                'image_path' => '/storage/galleries/prestasi.jpg',
                'caption' => 'Kolaborasi dosen dan mahasiswa dalam kegiatan penelitian, diseminasi ilmiah, dan pengabdian masyarakat.',
            ],
        ];

        foreach ($galleries as $gal) {
            Gallery::updateOrCreate(['title' => $gal['title']], $gal);
        }

        // 10. Carousel Banner Slides
        $carousels = [
            [
                'title' => 'Pusat Riset Kesehatan & Inovasi Ilmiah',
                'subtitle' => 'Mendorong penelitian berkualitas di bidang keperawatan, farmasi bahan alam, dan manajemen informasi kesehatan.',
                'image_path' => '/storage/carousels/beranda-web-1.jpg',
                'button_text' => 'Program Penelitian',
                'button_link' => '/halaman/penelitian',
                'order_index' => 1,
                'show_overlay' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Pengabdian kepada Masyarakat Berkarakter Kasih',
                'subtitle' => 'Menerapkan hasil riset berbasis bukti ilmiah untuk pemberdayaan dan peningkatan derajat kesehatan masyarakat.',
                'image_path' => '/storage/carousels/beranda-web-2.jpg',
                'button_text' => 'Program Pengmas',
                'button_link' => '/halaman/pengabdian-masyarakat',
                'order_index' => 2,
                'show_overlay' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Komite Etik Penelitian Kesehatan (KEPK)',
                'subtitle' => 'Layanan telaah etik protokol penelitian dan penerbitan Ethical Clearance secara profesional dan akuntabel.',
                'image_path' => '/storage/carousels/beranda-web-3.jpg',
                'button_text' => 'Layanan KEPK',
                'button_link' => '/halaman/komite-etik-kepk',
                'order_index' => 3,
                'show_overlay' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Sentra HKI & Publikasi Ilmiah Bereputasi',
                'subtitle' => 'Fasilitasi pendaftaran hak cipta, paten, serta pendampingan publikasi jurnal SINTA dan Scopus.',
                'image_path' => '/storage/carousels/beranda-web-4.jpg',
                'button_text' => 'Lihat Layanan',
                'button_link' => '/layanan',
                'order_index' => 4,
                'show_overlay' => true,
                'is_active' => true,
            ],
        ];

        foreach ($carousels as $c) {
            Carousel::updateOrCreate(['order_index' => $c['order_index']], $c);
        }

        // 11. Dynamic Pages for LPPM
        $pages = [
            [
                'slug' => 'profil-lppm',
                'title' => 'Profil LPPM',
                'banner_image' => '/storage/carousels/beranda-web-1.jpg',
                'order_index' => 1,
                'is_published' => true,
                'content' => '
                    <div class="space-y-6">
                        <div class="prose max-w-none text-slate-700 space-y-4">
                            <h3 class="text-xl font-bold text-slate-900 border-b border-slate-200 pb-2">Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)</h3>
                            <p class="leading-relaxed">
                                <strong>LPPM STIKES Panti Waluya Malang</strong> merupakan unsur pelaksana akademik di bawah koordinasi Ketua STIKES Panti Waluya Malang yang bertugas merencanakan, mengoordinasikan, memfasilitasi, memantau, dan mengevaluasi pelaksanaan kegiatan penelitian serta pengabdian kepada masyarakat.
                            </p>
                            <p class="leading-relaxed">
                                Dalam menjalankan perannya, LPPM berpedoman pada Rencana Induk Penelitian (RIP) dan Rencana Strategis (Renstra) Pengabdian kepada Masyarakat yang selaras dengan visi institusi dalam menghasilkan inovasi di bidang keperawatan, farmasi bahan alam, dan manajemen informasi kesehatan.
                            </p>
                            <p class="leading-relaxed">
                                LPPM juga menaungi <strong>Komite Etik Penelitian Kesehatan (KEPK)</strong> untuk menjamin kelayakan etik setiap penelitian kesehatan, serta <strong>Sentra HKI dan Unit Publikasi Ilmiah</strong> untuk mendorong hilirisasi karya intelektual dan diseminasi hasil riset pada jurnal nasional terakreditasi SINTA maupun jurnal internasional bereputasi.
                            </p>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'visi-misi',
                'title' => 'Visi & Misi LPPM',
                'banner_image' => '/storage/carousels/beranda-web-1.jpg',
                'order_index' => 2,
                'is_published' => true,
                'content' => '
                    <div class="space-y-8">
                        <div class="p-6 bg-cyan-50 border-l-4 border-cyan-700 rounded-r-xl">
                            <h3 class="text-xl font-bold text-cyan-950 mb-2 flex items-center">
                                <i class="fa-solid fa-eye text-cyan-700 mr-3"></i> Visi LPPM STIKES Panti Waluya Malang
                            </h3>
                            <p class="text-slate-800 text-base leading-relaxed">
                                Menjadi pusat penelitian kesehatan dan pengabdian kepada masyarakat yang unggul, inovatif, berbasis bukti ilmiah, dan berkarakter kasih di tingkat nasional maupun internasional pada tahun 2030.
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-4 flex items-center">
                                <i class="fa-solid fa-bullseye text-emerald-600 mr-3"></i> Misi LPPM
                            </h3>
                            <ol class="list-decimal list-inside space-y-3 text-slate-700 bg-white p-6 rounded-xl border border-slate-200">
                                <li class="leading-relaxed"><strong>Menyelenggarakan penelitian kesehatan yang berkualitas dan etis</strong>, berorientasi pada inovasi klinis, keperawatan, farmasi bahan alam, serta manajemen informasi kesehatan.</li>
                                <li class="leading-relaxed"><strong>Melaksanakan pengabdian kepada masyarakat berbasis bukti ilmiah (evidence-based)</strong> untuk meningkatkan derajat kesehatan dan kemandirian masyarakat.</li>
                                <li class="leading-relaxed"><strong>Memfasilitasi publikasi ilmiah dan hilirisasi inovasi</strong> pada jurnal nasional terakreditasi SINTA, jurnal internasional bereputasi (Scopus/WoS), serta perolehan Hak Kekayaan Intelektual (HKI).</li>
                                <li class="leading-relaxed"><strong>Menyelenggarakan layanan kaji etik penelitian kesehatan</strong> melalui Komite Etik Penelitian Kesehatan (KEPK) secara profesional dan akuntabel.</li>
                                <li class="leading-relaxed"><strong>Memperluas jejaring kemitraan riset dan pengabdian</strong> dengan rumah sakit, fasilitas kesehatan, pemerintah daerah, industri, dan perguruan tinggi mitra.</li>
                            </ol>
                        </div>

                        <div class="p-6 bg-amber-50 border-l-4 border-amber-500 rounded-r-xl">
                            <h3 class="text-xl font-bold text-amber-950 mb-2 flex items-center">
                                <i class="fa-solid fa-flag text-amber-600 mr-3"></i> Tujuan Strategis
                            </h3>
                            <p class="text-slate-800 text-base leading-relaxed">
                                Meningkatkan kuantitas dan kualitas penelitian serta pengabdian masyarakat sivitas akademika yang berdampak nyata bagi pengembangan ilmu pengetahuan kesehatan, pelayanan masyarakat, dan pencapaian akreditasi unggul institusi.
                            </p>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'tugas-fungsi',
                'title' => 'Tugas & Fungsi LPPM',
                'banner_image' => '/storage/carousels/beranda-web-2.jpg',
                'order_index' => 3,
                'is_published' => true,
                'content' => '
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-xl font-bold">
                                <i class="fa-solid fa-tasks"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">Tugas Pokok LPPM</h3>
                            <p class="text-slate-700 leading-relaxed">
                                Merencanakan, mengoordinasikan, memfasilitasi, memantau, dan mengevaluasi pelaksanaan penelitian dan pengabdian kepada masyarakat di lingkungan STIKES Panti Waluya Malang sesuai Rencana Induk Penelitian (RIP) dan Renstra Pengmas.
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">
                                <i class="fa-solid fa-cogs"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">Fungsi LPPM</h3>
                            <ul class="list-disc list-inside space-y-2 text-slate-700 text-sm leading-relaxed">
                                <li>Menyusun kebijakan, pedoman, dan standar operasional penelitian dan pengmas.</li>
                                <li>Mengelola hibah internal serta mendampingi pengajuan hibah eksternal (BIMA/DRTPM).</li>
                                <li>Menyelenggarakan telaah etik penelitian melalui Komite Etik (KEPK).</li>
                                <li>Memfasilitasi publikasi jurnal ilmiah, seminar nasional, dan pendaftaran Sentra HKI.</li>
                                <li>Membangun kerjasama riset dan pengmas dengan mitra kesehatan dan pemerintah.</li>
                            </ul>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'struktur-organisasi',
                'title' => 'Struktur Organisasi LPPM',
                'banner_image' => '/storage/carousels/beranda-web-1.jpg',
                'order_index' => 4,
                'is_published' => true,
                'content' => '
                    <div class="space-y-6">
                        <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h3 class="text-xl font-bold text-slate-900 flex items-center">
                                <i class="fa-solid fa-sitemap text-cyan-700 mr-3"></i> Susunan Unit & Bidang Kerja LPPM
                            </h3>
                            <p class="text-slate-600 text-sm leading-relaxed">
                                LPPM STIKES Panti Waluya Malang dipimpin oleh Kepala LPPM yang bertanggung jawab kepada Ketua STIKES, didukung oleh Sekretaris dan koordinator bidang operasional:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">1. Kepala LPPM</div>
                                    <p class="text-xs text-slate-600 mt-1">Pengarah kebijakan, tata kelola riset, pengmas, serta kemitraan strategis.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">2. Sekretaris & Administrasi</div>
                                    <p class="text-xs text-slate-600 mt-1">Pengelolaan administrasi, surat tugas, kontrak hibah, dan arsip luaran.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">3. Bidang Penelitian & Publikasi</div>
                                    <p class="text-xs text-slate-600 mt-1">Pengelolaan hibah riset, review proposal, monev, dan insentif jurnal.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">4. Bidang Pengabdian Masyarakat</div>
                                    <p class="text-xs text-slate-600 mt-1">Koordinasi hibah pengmas, desa binaan, dan pemberdayaan komunitas.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">5. Komite Etik (KEPK)</div>
                                    <p class="text-xs text-slate-600 mt-1">Telaah etik protokol penelitian kesehatan & penerbitan Ethical Clearance.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="font-bold text-slate-900">6. Sentra HKI & Inovasi</div>
                                    <p class="text-xs text-slate-600 mt-1">Pendampingan pendaftaran Hak Cipta, Paten, dan hilirisasi inovasi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <a href="/profil#struktur" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-cyan-700 text-white font-bold text-sm hover:bg-cyan-800 transition shadow-sm">
                                <i class="fa-solid fa-users mr-2"></i> Lihat Daftar Personalia Lengkap
                            </a>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'penelitian',
                'title' => 'Bidang Penelitian & Hibah',
                'banner_image' => '/storage/carousels/beranda-web-1.jpg',
                'order_index' => 5,
                'is_published' => true,
                'content' => '
                    <div class="space-y-8">
                        <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h3 class="text-xl font-bold text-slate-900">Fokus Unggulan Penelitian</h3>
                            <p class="text-slate-700 leading-relaxed">
                                Mengacu pada Rencana Induk Penelitian (RIP) STIKES Panti Waluya Malang, kegiatan riset difokuskan pada pengembangan ilmu dan teknologi kesehatan terapan yang berkarakter kasih:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                                <div class="p-5 rounded-xl bg-cyan-50 border border-cyan-100 space-y-2">
                                    <div class="text-cyan-700 text-xl"><i class="fa-solid fa-user-nurse"></i></div>
                                    <h4 class="font-bold text-slate-900">Keperawatan Klinis & Komunitas</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">Asuhan keperawatan geriatri, paliatif, gawat darurat, dan promosi kesehatan keluarga.</p>
                                </div>
                                <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-100 space-y-2">
                                    <div class="text-emerald-700 text-xl"><i class="fa-solid fa-mortise-pestle"></i></div>
                                    <h4 class="font-bold text-slate-900">Farmasi Bahan Alam & Klinis</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">Formulasi sediaan herbal, standarisasi ekstrak tanaman obat, dan pelayanan farmasi komunitas.</p>
                                </div>
                                <div class="p-5 rounded-xl bg-indigo-50 border border-indigo-100 space-y-2">
                                    <div class="text-indigo-700 text-xl"><i class="fa-solid fa-laptop-medical"></i></div>
                                    <h4 class="font-bold text-slate-900">Informatika & Rekam Medis</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">Rekam Medis Elektronik (RME), integrasi SATUSEHAT, koding klinis, dan analitika data kesehatan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-900 text-white rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <h4 class="text-lg font-bold">Siap Mengajukan Proposal Penelitian?</h4>
                                <p class="text-sm text-slate-300">Unduh panduan & template resmi atau ajukan konsultasi hibah bersama tim LPPM.</p>
                            </div>
                            <a href="/layanan/pengajuan-hibah-penelitian" class="px-5 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm transition whitespace-nowrap">
                                Alur Pengajuan Hibah
                            </a>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'pengabdian-masyarakat',
                'title' => 'Bidang Pengabdian kepada Masyarakat',
                'banner_image' => '/storage/carousels/beranda-web-2.jpg',
                'order_index' => 6,
                'is_published' => true,
                'content' => '
                    <div class="space-y-8">
                        <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h3 class="text-xl font-bold text-slate-900">Program Pengabdian kepada Masyarakat</h3>
                            <p class="text-slate-700 leading-relaxed">
                                Kegiatan Pengabdian kepada Masyarakat (Pengmas) di STIKES Panti Waluya Malang merupakan wujud hilirisasi hasil penelitian ke tengah masyarakat melalui pendekatan promotif, preventif, dan pemberdayaan kader kesehatan.
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                                <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                    <h4 class="font-bold text-slate-900"><i class="fa-solid fa-house-medical text-cyan-700 mr-2"></i> Desa & Kelurahan Binaan</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">Program pendampingan berkelanjutan bersama puskesmas, posyandu lansia, dan kader kesehatan desa.</p>
                                </div>
                                <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                    <h4 class="font-bold text-slate-900"><i class="fa-solid fa-people-group text-emerald-600 mr-2"></i> Pengmas Berbasis Ipteks & Riset</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">Penerapan teknologi tepat guna, edukasi obat (DAGUSIBU), dan digitalisasi administrasi faskes mitra.</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-cyan-800 text-white rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <h4 class="text-lg font-bold">Ajukan Program Pengabdian Masyarakat</h4>
                                <p class="text-sm text-cyan-100">Lihat persyaratan mitra, prosedur pengajuan, dan luaran wajib pengmas.</p>
                            </div>
                            <a href="/layanan/pengajuan-pengabdian-masyarakat" class="px-5 py-2.5 rounded-xl bg-white text-cyan-900 font-bold text-sm hover:bg-cyan-50 transition whitespace-nowrap">
                                Panduan Pengmas
                            </a>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'komite-etik-kepk',
                'title' => 'Komite Etik Penelitian Kesehatan (KEPK)',
                'banner_image' => '/storage/carousels/beranda-web-3.jpg',
                'order_index' => 7,
                'is_published' => true,
                'content' => '
                    <div class="space-y-8">
                        <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h3 class="text-xl font-bold text-slate-900">Tentang KEPK STIKES Panti Waluya Malang</h3>
                            <p class="text-slate-700 leading-relaxed">
                                Komite Etik Penelitian Kesehatan (KEPK) bertugas melakukan telaah etik terhadap protokol penelitian kesehatan yang melibatkan subjek manusia maupun hewan coba untuk melindungi hak, keselamatan, dan kesejahteraan subjek penelitian serta menjamin validitas ilmiah riset.
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                    <div class="font-bold text-emerald-900 text-sm">1. Exempt (Bebas Telaah)</div>
                                    <p class="text-xs text-slate-600 mt-1">Penelitian dengan risiko minimal tanpa data identitas sensitif responden.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                                    <div class="font-bold text-amber-900 text-sm">2. Expedited (Telaah Cepat)</div>
                                    <p class="text-xs text-slate-600 mt-1">Penelitian risiko rendah dengan prosedur pengumpulan data non-invasif.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200">
                                    <div class="font-bold text-rose-900 text-sm">3. Full Board (Telaah Penuh)</div>
                                    <p class="text-xs text-slate-600 mt-1">Penelitian intervensi klinis atau melibatkan kelompok rentan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-3">
                            <h4 class="text-lg font-bold text-slate-900">Kelengkapan Berkas Pengajuan Ethical Clearance</h4>
                            <ul class="list-disc list-inside space-y-2 text-sm text-slate-700">
                                <li>Formulir Pengajuan Kaji Etik Penelitian Kesehatan.</li>
                                <li>Protokol penelitian lengkap (Bab 1–3) dan instrumen/kuesioner penelitian.</li>
                                <li>Naskah Penjelasan Sebelum Persetujuan (PSP) dan lembar Informed Consent.</li>
                                <li>Biodata peneliti utama dan anggota peneliti.</li>
                            </ul>
                        </div>
                    </div>
                ',
            ],
            [
                'slug' => 'sentra-hki-publikasi',
                'title' => 'Sentra HKI & Publikasi Ilmiah',
                'banner_image' => '/storage/carousels/beranda-web-4.jpg',
                'order_index' => 8,
                'is_published' => true,
                'content' => '
                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-3">
                                <div class="text-cyan-700 text-2xl"><i class="fa-solid fa-copyright"></i></div>
                                <h3 class="text-xl font-bold text-slate-900">Sentra HKI</h3>
                                <p class="text-sm text-slate-700 leading-relaxed">
                                    Melayani konsultasi, verifikasi berkas, dan pendaftaran Hak Cipta (buku, modul, poster, aplikasi, video edukasi) serta Paten Sederhana ke Direktorat Jenderal Kekayaan Intelektual (DJKI) Kemenkumham RI.
                                </p>
                            </div>
                            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-3">
                                <div class="text-indigo-700 text-2xl"><i class="fa-solid fa-book-open"></i></div>
                                <h3 class="text-xl font-bold text-slate-900">Publikasi & Insentif Jurnal</h3>
                                <p class="text-sm text-slate-700 leading-relaxed">
                                    Mendampingi publikasi artikel ilmiah pada jurnal nasional terakreditasi SINTA 1–6 serta jurnal internasional bereputasi Scopus/WoS, didukung program insentif publikasi dan penerbitan buku ber-ISBN.
                                </p>
                            </div>
                        </div>
                    </div>
                ',
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 12. Hierarchical Navigation Menus for LPPM
        NavMenu::truncate();

        // 1. Beranda
        NavMenu::create([
            'label' => 'Beranda',
            'url' => '/',
            'target' => '_self',
            'order_index' => 1,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // 2. Profil LPPM (Dropdown)
        $menuProfil = NavMenu::create([
            'label' => 'Profil LPPM',
            'url' => '#',
            'target' => '_self',
            'order_index' => 2,
            'is_active' => true,
            'parent_id' => null,
        ]);

        NavMenu::create(['label' => 'Tentang LPPM', 'url' => '/halaman/profil-lppm', 'target' => '_self', 'order_index' => 1, 'is_active' => true, 'parent_id' => $menuProfil->id]);
        NavMenu::create(['label' => 'Visi & Misi', 'url' => '/halaman/visi-misi', 'target' => '_self', 'order_index' => 2, 'is_active' => true, 'parent_id' => $menuProfil->id]);
        NavMenu::create(['label' => 'Struktur Organisasi', 'url' => '/halaman/struktur-organisasi', 'target' => '_self', 'order_index' => 3, 'is_active' => true, 'parent_id' => $menuProfil->id]);
        NavMenu::create(['label' => 'Tugas & Fungsi', 'url' => '/halaman/tugas-fungsi', 'target' => '_self', 'order_index' => 4, 'is_active' => true, 'parent_id' => $menuProfil->id]);

        // 3. Penelitian
        NavMenu::create([
            'label' => 'Penelitian',
            'url' => '/halaman/penelitian',
            'target' => '_self',
            'order_index' => 3,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // 4. Pengabdian
        NavMenu::create([
            'label' => 'Pengabdian',
            'url' => '/halaman/pengabdian-masyarakat',
            'target' => '_self',
            'order_index' => 4,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // 5. KEPK & HKI (Dropdown)
        $menuKepkHki = NavMenu::create([
            'label' => 'KEPK & HKI',
            'url' => '#',
            'target' => '_self',
            'order_index' => 5,
            'is_active' => true,
            'parent_id' => null,
        ]);

        NavMenu::create(['label' => 'Komite Etik (KEPK)', 'url' => '/halaman/komite-etik-kepk', 'target' => '_self', 'order_index' => 1, 'is_active' => true, 'parent_id' => $menuKepkHki->id]);
        NavMenu::create(['label' => 'Sentra HKI & Publikasi', 'url' => '/halaman/sentra-hki-publikasi', 'target' => '_self', 'order_index' => 2, 'is_active' => true, 'parent_id' => $menuKepkHki->id]);

        // 6. Layanan
        NavMenu::create([
            'label' => 'Layanan',
            'url' => '/layanan',
            'target' => '_self',
            'order_index' => 6,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // 7. Berita & Agenda (Dropdown)
        $menuInfo = NavMenu::create([
            'label' => 'Berita & Agenda',
            'url' => '#',
            'target' => '_self',
            'order_index' => 7,
            'is_active' => true,
            'parent_id' => null,
        ]);

        NavMenu::create(['label' => 'Berita & Pengumuman', 'url' => '/berita', 'target' => '_self', 'order_index' => 1, 'is_active' => true, 'parent_id' => $menuInfo->id]);
        NavMenu::create(['label' => 'Agenda Kegiatan', 'url' => '/agenda', 'target' => '_self', 'order_index' => 2, 'is_active' => true, 'parent_id' => $menuInfo->id]);
        NavMenu::create(['label' => 'Galeri Kegiatan', 'url' => '/galeri', 'target' => '_self', 'order_index' => 3, 'is_active' => true, 'parent_id' => $menuInfo->id]);

        // 8. Unduhan
        NavMenu::create([
            'label' => 'Unduhan',
            'url' => '/unduhan',
            'target' => '_self',
            'order_index' => 8,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // 9. Kontak
        NavMenu::create([
            'label' => 'Kontak',
            'url' => '/kontak',
            'target' => '_self',
            'order_index' => 9,
            'is_active' => true,
            'parent_id' => null,
        ]);
    }
}
