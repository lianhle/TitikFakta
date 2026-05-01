<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use App\Models\TrendingTopic;
use App\Models\BreakingNews;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@titikfakta.id')->first();
        if (!$admin) return;

        $categories = Category::all()->keyBy('slug');
        
        // Tags
        $tags = ['Berita Terkini', 'Fakta', 'Eksklusif', 'Investigasi', 'Viral'];
        foreach ($tags as $tagName) {
            Tag::firstOrCreate(['name' => $tagName], ['slug' => Str::slug($tagName)]);
        }
        $tagModels = Tag::all();

        $articles = [
            // NASIONAL
            [
                'category' => 'nasional',
                'title' => 'Pembangunan IKN Masuk Tahap Akhir, Presiden Siap Pindah',
                'excerpt' => 'Proyek Ibu Kota Nusantara (IKN) kini mencapai progres signifikan di atas 85%, siap untuk dihuni mulai kuartal ketiga tahun ini.',
                'image' => 'articles/nasional_1.png',
                'caption' => 'Pembangunan gedung pemerintahan di kawasan inti pusat IKN.',
                'content' => 'Pembangunan Ibu Kota Nusantara (IKN) di Kalimantan Timur terus dikebut. Presiden Joko Widodo dijadwalkan akan mulai berkantor secara permanen di IKN dalam beberapa bulan ke depan. Seluruh infrastruktur dasar seperti air bersih, listrik, dan jalan utama dilaporkan telah siap 100%. Tim redaksi TitikFakta memantau langsung dari lapangan bahwa gedung-gedung kementerian sudah dalam tahap finishing interior.'
            ],
            [
                'category' => 'nasional',
                'title' => 'Transformasi Transportasi Publik Jakarta: Integrasi MRT dan LRT',
                'excerpt' => 'Jakarta semakin ramah transportasi publik dengan terintegrasinya jalur MRT, LRT, dan TransJakarta dalam satu sistem pembayaran.',
                'image' => 'articles/nasional_2.png',
                'caption' => 'Rangkaian kereta MRT melintas di Stasiun Bundaran HI.',
                'content' => 'Langkah besar diambil Pemerintah Provinsi DKI Jakarta dalam menata sistem transportasi. Kini, warga dapat menikmati perjalanan lintas moda dengan tarif terintegrasi yang lebih ekonomis. Peningkatan fasilitas di stasiun-stasiun utama membuat perpindahan antar moda menjadi lebih nyaman dan efisien, mengurangi ketergantungan pada kendaraan pribadi.'
            ],
            // POLITIK
            [
                'category' => 'politik',
                'title' => 'Peta Koalisi Menjelang Pemilu 2029 Mulai Terbentuk',
                'excerpt' => 'Meski masih jauh, partai-partai besar mulai melakukan safari politik untuk menjajaki kemungkinan koalisi strategis.',
                'image' => 'articles/politik_1.png',
                'caption' => 'Pertemuan tertutup antar pimpinan partai politik di Jakarta.',
                'content' => 'Dinamika politik Indonesia mulai menghangat. Beberapa ketua umum partai politik tertangkap kamera melakukan pertemuan santai namun bermakna strategis. Pengamat menilai ini adalah langkah awal pembentukan poros koalisi untuk mengusung calon potensial di masa depan. Fokus utama masih pada stabilitas pemerintahan saat ini sambil menyiapkan estafet kepemimpinan.'
            ],
            [
                'category' => 'politik',
                'title' => 'DPR Sahkan Undang-Undang Perlindungan Data Pribadi Versi Baru',
                'excerpt' => 'Undang-undang baru ini memberikan sanksi lebih berat bagi korporasi yang menyalahgunakan data pengguna.',
                'image' => 'articles/politik_2.png',
                'caption' => 'Suasana rapat paripurna DPR RI saat pengesahan undang-undang.',
                'content' => 'Dalam sidang paripurna yang berlangsung khidmat, DPR RI resmi mensahkan revisi UU Perlindungan Data Pribadi. UU ini dirancang untuk menjawab tantangan kebocoran data yang marak terjadi. Masyarakat kini memiliki payung hukum yang lebih kuat untuk menuntut ganti rugi jika data pribadi mereka dikelola secara sembarangan oleh penyedia jasa digital.'
            ],
            // EKONOMI
            [
                'category' => 'ekonomi',
                'title' => 'Pertumbuhan Ekonomi Indonesia Stabil di Angka 5,2%',
                'excerpt' => 'Di tengah ketidakpastian global, ekonomi Indonesia tetap menunjukkan daya tahan yang luar biasa berkat konsumsi domestik.',
                'image' => 'articles/ekonomi_1.png',
                'caption' => 'Gedung pencakar langit di kawasan bisnis Sudirman, Jakarta.',
                'content' => 'Laporan terbaru Badan Pusat Statistik (BPS) menunjukkan optimisme bagi ekonomi nasional. Dengan pertumbuhan stabil di atas 5%, Indonesia diprediksi tetap menjadi salah satu mesin pertumbuhan ekonomi di Asia Tenggara. Sektor digital dan manufaktur menjadi kontributor utama, didorong oleh masuknya investasi asing langsung yang terus mengalir.'
            ],
            [
                'category' => 'ekonomi',
                'title' => 'UMKM Digital Go Global: Ekspor Produk Lokal Meningkat',
                'excerpt' => 'Melalui platform e-commerce, produk kerajinan tangan lokal kini menembus pasar Eropa dan Amerika Serikat.',
                'image' => 'articles/ekonomi_2.png',
                'caption' => 'Produk UMKM lokal yang siap dikirim ke pasar internasional.',
                'content' => 'Digitalisasi bukan lagi pilihan, melainkan keharusan bagi UMKM. Kisah sukses pengrajin lokal yang berhasil mengekspor ribuan unit produknya melalui media sosial menjadi bukti nyata. Pemerintah terus memberikan dukungan melalui pelatihan branding dan kemudahan logistik internasional agar semakin banyak UMKM yang bisa bersaing di kancah global.'
            ],
            // HUKUM
            [
                'category' => 'hukum',
                'title' => 'MA Tolak Kasasi Korupsi Dana Bansos, Hukuman Tetap Maksimal',
                'excerpt' => 'Mahkamah Agung menguatkan putusan pengadilan tinggi terhadap terdakwa utama kasus korupsi dana bantuan sosial.',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Palu hakim sebagai simbol keadilan dalam persidangan.',
                'content' => 'Kepastian hukum akhirnya tercapai dalam kasus yang menyita perhatian publik ini. MA menilai tidak ada alasan yuridis untuk membatalkan putusan sebelumnya. Langkah ini diapresiasi oleh aktivis anti-korupsi sebagai sinyal kuat bahwa tidak ada tempat bagi penyeleweng dana rakyat dalam sistem hukum Indonesia.'
            ],
            [
                'category' => 'hukum',
                'title' => 'Reformasi Kepolisian: Peningkatan Transparansi Pelayanan Publik',
                'excerpt' => 'Polri meluncurkan aplikasi baru untuk mempermudah masyarakat melaporkan keluhan secara langsung dan transparan.',
                'image' => 'https://images.unsplash.com/photo-1505663912202-ac22d4cb3707?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Fasilitas pelayanan publik yang modern di kantor kepolisian.',
                'content' => 'Reformasi internal di tubuh kepolisian terus berlanjut. Fokus utama kini beralih pada pemanfaatan teknologi untuk meminimalkan praktik pungli. Dengan sistem pelaporan digital, setiap aduan masyarakat akan tercatat secara sistematis dan bisa dipantau progresnya oleh pelapor, menciptakan akuntabilitas yang lebih tinggi.'
            ],
            // INTERNASIONAL
            [
                'category' => 'internasional',
                'title' => 'KTT G20 di Brasil: Fokus pada Pengentasan Kemiskinan',
                'excerpt' => 'Para pemimpin dunia berkumpul di Rio de Janeiro untuk membahas solusi konkret terhadap krisis pangan global.',
                'image' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Pertemuan tingkat tinggi para pemimpin dunia di G20.',
                'content' => 'Dunia sedang menghadapi tantangan serius dalam hal ketahanan pangan. KTT G20 tahun ini menjadi momentum penting bagi negara-negara maju dan berkembang untuk bersinergi. Kesepakatan bantuan pendanaan untuk negara-negara terdampak konflik diharapkan bisa segera diimplementasikan guna mencegah krisis kemanusiaan yang lebih dalam.'
            ],
            [
                'category' => 'internasional',
                'title' => 'Eksplorasi Ruang Angkasa: NASA Temukan Planet Layak Huni Baru',
                'excerpt' => 'Teleskop James Webb menangkap tanda-tanda atmosfer serupa Bumi di sebuah planet berjarak 40 tahun cahaya.',
                'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Ilustrasi planet asing yang ditemukan di sistem bintang jauh.',
                'content' => 'Penemuan ini menggemparkan komunitas sains internasional. Planet yang diberi kode Kepler-186f ini memiliki suhu yang memungkinkan adanya air dalam bentuk cair. Meski jaraknya sangat jauh untuk dijangkau dengan teknologi saat ini, penemuan ini memberikan harapan baru dalam pencarian kehidupan di luar sistem tata surya kita.'
            ],
            // TEKNOLOGI
            [
                'category' => 'teknologi',
                'title' => 'Revolusi AI di Indonesia: Start-up Lokal Mulai Unjuk Gigi',
                'excerpt' => 'Banyak start-up baru di Jakarta mulai mengintegrasikan kecerdasan buatan untuk solusi layanan pelanggan dan kesehatan.',
                'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Visualisasi teknologi AI yang semakin terintegrasi dalam kehidupan.',
                'content' => 'Era kecerdasan buatan telah tiba di tanah air. Tidak hanya menggunakan teknologi global, developer lokal kini mulai mengembangkan model bahasa sendiri yang lebih relevan dengan budaya dan bahasa Indonesia. Hal ini diharapkan dapat meningkatkan efisiensi di berbagai sektor industri tanpa menghilangkan sentuhan manusiawi.'
            ],
            [
                'category' => 'teknologi',
                'title' => 'Jaringan 6G Mulai Diuji Coba di Laboratorium Teknologi',
                'excerpt' => 'Meski 5G belum merata, pengembangan jaringan generasi ke-6 sudah menjanjikan kecepatan ribuan kali lipat.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Perangkat jaringan tingkat tinggi untuk uji coba koneksi masa depan.',
                'content' => 'Para peneliti di pusat riset teknologi terkemuka sedang melakukan terobosan besar. Teknologi 6G diprediksi akan mengubah total cara kita berinteraksi dengan perangkat digital, memungkinkan aplikasi realitas tertambah (AR) yang benar-benar imersif secara real-time tanpa lag sama sekali.'
            ],
            // OLAHRAGA
            [
                'category' => 'olahraga',
                'title' => 'Timnas Indonesia Masuk 50 Besar Ranking FIFA',
                'excerpt' => 'Pencapaian bersejarah bagi sepak bola Indonesia setelah serangkaian kemenangan di kualifikasi Piala Dunia.',
                'image' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Suporter Garuda membentangkan bendera di stadion.',
                'content' => 'Kebangkitan sepak bola nasional sudah di depan mata. Dengan strategi kepelatihan yang tepat dan pembinaan usia dini yang mulai membuahkan hasil, Timnas Indonesia kini disegani di level internasional. Dukungan penuh dari suporter menjadi bahan bakar utama bagi para pemain untuk terus mencetak prestasi baru.'
            ],
            [
                'category' => 'olahraga',
                'title' => 'Persiapan Olimpiade 2028: Atlet Bulu Tangkis Intensif Latihan',
                'excerpt' => 'Target medali emas tetap menjadi prioritas utama bagi kontingen bulu tangkis Indonesia di ajang empat tahunan tersebut.',
                'image' => 'https://images.unsplash.com/photo-1626225967045-944002b8c480?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Latihan keras para atlet untuk mengharumkan nama bangsa.',
                'content' => 'Pelatnas Cipayung terlihat sibuk seperti biasanya, namun dengan intensitas yang lebih tinggi. Para pelatih fokus pada peningkatan fisik dan penguatan mental bertanding. Bulu tangkis tetap menjadi tumpuan harapan Indonesia untuk membawa pulang medali emas dari panggung tertinggi olahraga dunia.'
            ],
            // SOSIAL BUDAYA
            [
                'category' => 'sosial-budaya',
                'title' => 'Festival Budaya Nusantara: Merayakan Keberagaman Suku',
                'excerpt' => 'Ribuan peserta dari Sabang sampai Merauke menampilkan tarian dan adat istiadat mereka di pusat kota.',
                'image' => 'https://images.unsplash.com/photo-1517404212328-40a6b7322d3f?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Warna-warni kostum tradisional dalam festival budaya.',
                'content' => 'Keberagaman adalah kekayaan terbesar Indonesia. Festival ini bukan sekadar tontonan, melainkan pengingat akan pentingnya menjaga kerukunan dan melestarikan warisan leluhur. Pengunjung yang datang dari berbagai penjuru dunia terpesona oleh keragaman identitas yang bersatu dalam semangat Bhinneka Tunggal Ika.'
            ],
            [
                'category' => 'sosial-budaya',
                'title' => 'Pelestarian Candi Borobudur Melalui Teknologi VR',
                'excerpt' => 'Kini masyarakat bisa menjelajahi setiap sudut candi secara virtual tanpa merusak struktur batu aslinya.',
                'image' => 'https://images.unsplash.com/photo-1622979135225-d2ba269cf1ac?auto=format&fit=crop&q=80&w=1200&h=675',
                'caption' => 'Pengalaman virtual mengunjungi situs bersejarah.',
                'content' => 'Teknologi memberikan cara baru dalam mengonsumsi konten sejarah. Melalui VR, pengunjung bisa melihat rekonstruksi candi di masa kejayaannya ribuan tahun lalu. Inovasi ini sangat penting untuk mengurangi beban fisik pada struktur candi Borobudur sekaligus memberikan edukasi yang interaktif bagi generasi muda.'
            ],
        ];

        foreach ($articles as $data) {
            $cat = $categories[$data['category']];
            $article = Article::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'excerpt' => $data['excerpt'],
                'body' => $data['content'],
                'cover_image' => $data['image'],
                'cover_caption' => $data['caption'],
                'author_id' => $admin->id,
                'category_id' => $cat->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subHours(rand(1, 48)),
                'is_featured' => rand(0, 10) > 8,
                'view_count' => rand(100, 5000),
                'read_time_min' => rand(3, 10),
            ]);

            // Random tags
            $article->tags()->attach($tagModels->random(rand(1, 3))->pluck('id'));
        }

        // ── Trending Topics ───────────────────────────────────────────────
        $trending = [
            ['label' => 'Pembangunan IKN', 'link_url' => '/kategori/nasional'],
            ['label' => 'Ekonomi RI 2025', 'link_url' => '/kategori/ekonomi'],
            ['label' => 'Revolusi AI', 'link_url' => '/kategori/teknologi'],
            ['label' => 'KTT G20', 'link_url' => '/kategori/internasional'],
            ['label' => 'Garuda Mendunia', 'link_url' => '/kategori/olahraga'],
        ];

        foreach ($trending as $i => $item) {
            TrendingTopic::create(array_merge($item, ['order' => $i + 1, 'created_by' => $admin->id]));
        }

        // ── Breaking News ─────────────────────────────────────────────────
        $latestArticle = Article::orderBy('published_at', 'desc')->first();
        if ($latestArticle) {
            BreakingNews::create([
                'article_id' => $latestArticle->id,
                'is_active' => true,
                'order' => 1,
            ]);
        }
    }
}
