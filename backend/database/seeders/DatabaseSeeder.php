<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────────────────────
        $roles = [
            ['name' => 'Super Admin',   'slug' => 'super_admin',  'description' => 'Akses penuh ke seluruh sistem'],
            ['name' => 'Admin',         'slug' => 'admin',        'description' => 'Manajemen konten dan pengguna'],
            ['name' => 'Editor',        'slug' => 'editor',       'description' => 'Review dan publikasi artikel'],
            ['name' => 'Journalist',    'slug' => 'journalist',   'description' => 'Menulis dan mengedit artikel sendiri'],
            ['name' => 'Contributor',   'slug' => 'contributor',  'description' => 'Mengirim artikel untuk direview'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }

        $superAdminRole = Role::where('slug', 'super_admin')->first();

        // ── Super Admin User ───────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@titikfakta.id'],
            [
                'name'      => 'Super Admin',
                'slug'      => 'super-admin',
                'password'  => Hash::make('TitikFakta@2025'),
                'role_id'   => $superAdminRole->id,
                'is_active' => true,
            ]
        );

        // ── Categories ────────────────────────────────────────────────────
        $categories = [
            ['name' => 'Nasional',      'slug' => 'nasional',       'color' => '#c0392b', 'description' => 'Berita nasional Indonesia'],
            ['name' => 'Politik',       'slug' => 'politik',        'color' => '#2980b9', 'description' => 'Berita politik dan pemerintahan'],
            ['name' => 'Ekonomi',       'slug' => 'ekonomi',        'color' => '#27ae60', 'description' => 'Berita ekonomi dan bisnis'],
            ['name' => 'Hukum',         'slug' => 'hukum',          'color' => '#8e44ad', 'description' => 'Berita hukum dan peradilan'],
            ['name' => 'Internasional', 'slug' => 'internasional',  'color' => '#e67e22', 'description' => 'Berita mancanegara'],
            ['name' => 'Teknologi',     'slug' => 'teknologi',      'color' => '#16a085', 'description' => 'Berita teknologi dan digital'],
            ['name' => 'Olahraga',      'slug' => 'olahraga',       'color' => '#f39c12', 'description' => 'Berita olahraga'],
            ['name' => 'Sosial Budaya', 'slug' => 'sosial-budaya',  'color' => '#d35400', 'description' => 'Berita sosial dan budaya'],
        ];

        foreach ($categories as $i => $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['order' => $i + 1, 'is_active' => true])
            );
        }

        // ── Site Settings ─────────────────────────────────────────────────
        $settings = [
            ['key' => 'site_name',        'value' => 'TitikFakta',                           'group' => 'general'],
            ['key' => 'site_tagline',     'value' => 'Berita Tepat, Fakta Terpercaya',        'group' => 'general'],
            ['key' => 'site_email',       'value' => 'redaksi@titikfakta.id',                 'group' => 'general'],
            ['key' => 'site_phone',       'value' => '+62 21 1234 5678',                      'group' => 'general'],
            ['key' => 'site_address',     'value' => 'Jakarta, Indonesia',                    'group' => 'general'],
            ['key' => 'seo_description',  'value' => 'Portal berita digital terpercaya',      'group' => 'seo'],
            ['key' => 'seo_keywords',     'value' => 'berita, fakta, indonesia, terkini',     'group' => 'seo'],
            ['key' => 'articles_per_page','value' => '15',                                    'group' => 'content'],
            ['key' => 'breaking_active',  'value' => '1',                                     'group' => 'content'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        // ── News Articles ─────────────────────────────────────────────────
        $this->call(ArticleSeeder::class);
    }
}
