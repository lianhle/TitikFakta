<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DummyArticleSeeder extends Seeder
{
    public function run()
    {
        // 1. Matikan pengecekan foreign key sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Kosongkan tabel artikel beserta relasinya
        DB::table('article_tags')->truncate();
        DB::table('article_views')->truncate();
        DB::table('article_revisions')->truncate();
        DB::table('articles')->truncate();

        // 3. Hidupkan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Semua artikel lama berhasil dihapus.');

        // 4. Ambil kategori dan admin
        $categories = Category::all();
        $admin = User::first();
        $authorId = $admin ? $admin->id : 1;

        if ($categories->isEmpty()) {
            $this->command->warn('Tidak ada kategori ditemukan. Silakan buat kategori terlebih dahulu.');
            return;
        }

        $count = 0;

        // 5. Buat 2 artikel per kategori
        foreach ($categories as $category) {
            for ($i = 1; $i <= 2; $i++) {
                $title = "Kabar Terkini Seputar {$category->name} - Laporan {$i}";
                $slug = Str::slug($title . '-' . time() . rand(100, 999));
                
                Article::create([
                    'title'         => $title,
                    'slug'          => $slug,
                    'excerpt'       => "Ini adalah ringkasan berita eksklusif mengenai perkembangan terbaru di sektor " . strtolower($category->name) . ". Simak informasi selengkapnya.",
                    'body'          => "<p>Berita ini memberikan tinjauan mendalam mengenai situasi terkini di bidang <strong>" . $category->name . "</strong>. Beberapa hari terakhir, masyarakat dihebohkan dengan berbagai perkembangan signifikan yang mempengaruhi berbagai lapisan masyarakat.</p>
                                        <p>Menurut beberapa pakar dan sumber terpercaya yang kami himpun, tren ini diprediksi akan terus berlanjut hingga akhir tahun. \"Kita harus siap menghadapi dinamika yang cepat berubah ini,\" ungkap salah satu analis terkemuka.</p>
                                        <p>Selain itu, pemerintah bersama stakeholder terkait terus memformulasikan strategi yang tepat agar dampak yang ditimbulkan bisa membawa efek positif jangka panjang. Kami akan terus memantau dan memberikan update terbaru mengenai isu ini.</p>",
                    'cover_image'   => null,
                    'cover_caption' => null,
                    'author_id'     => $authorId,
                    'category_id'   => $category->id,
                    'status'        => 'published',
                    'published_at'  => now()->subDays(rand(0, 7)), // publish date acak dalam 7 hari terakhir
                    'is_breaking'   => false,
                    'is_featured'   => false,
                    'view_count'    => rand(10, 500)
                ]);
                
                $count++;
            }
        }

        $this->command->info("Berhasil membuat {$count} artikel baru untuk {$categories->count()} kategori.");
    }
}
