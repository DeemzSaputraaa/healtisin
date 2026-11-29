<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * CATATAN:
 * Tabel `site_settings` (migration 2025_03_20_172920) hanya memiliki kolom
 * `id` dan `timestamps` — belum ada kolom pengaturan apa pun, tidak memiliki
 * model Eloquent, dan tidak direferensikan di controller maupun view mana pun.
 *
 * Karena itu seeder ini sengaja tidak mengisi data. Bila nanti tabel ini
 * dikembangkan (ditambah kolom seperti site_name, logo, dll.), isi data
 * default-nya di sini dengan pola idempotent agar aman dijalankan berulang.
 */
class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tidak ada data default untuk di-seed saat ini.
        // Seeder ini tetap ada agar `--class=SiteSettingsSeeder` tidak error.
        DB::table('site_settings')->count();
    }
}
