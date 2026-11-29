<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\PricingConfig;
use App\Models\User;
use App\Models\Admin;
use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Seeder ini bersifat IDEMPOTENT: aman dijalankan berkali-kali
     * tanpa menghasilkan error duplikasi data atau data ganda.
     */
    public function run(): void
    {
        // ---------------------------------------------------------------
        // Data default/tetap
        // ---------------------------------------------------------------
        $this->seedDefaultUser();

        $this->call([
            AdminSeeder::class,          // Admin default
            InformationSeeder::class,    // Data informasi website dan produk
            PricingConfigSeeder::class,  // Konfigurasi harga paket langganan
        ]);

        // ---------------------------------------------------------------
        // Data dummy (hanya untuk environment local/development)
        // ---------------------------------------------------------------
        if (app()->environment('local', 'development')) {
            $this->seedDummyData();
        }
    }

    /**
     * Buat user default hanya jika belum ada.
     */
    private function seedDefaultUser(): void
    {
        User::firstOrCreate(
            ['email' => 'healtisin@gmail.com'],
            [
                'name' => 'admin',
                'username' => 'healtisin',
                'password' => Hash::make('12345'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }

    /**
     * Buat data dummy. Hanya dijalankan jika data dummy belum ada,
     * sehingga tidak menumpuk data setiap kali seeder dijalankan.
     */
    private function seedDummyData(): void
    {
        // User dummy: hanya dibuat jika tabel users masih berisi user default saja
        if (User::where('email', '!=', 'healtisin@gmail.com')->count() === 0) {
            User::factory()
                ->count(20)
                ->unverified()
                ->create();

            User::factory()
                ->count(20)
                ->active()
                ->create();

            User::factory()
                ->count(20)
                ->active()
                ->proSubscription()
                ->create();
        }

        // Berita dummy
        if (News::count() === 0) {
            News::factory(10)->create();
        }

        // Transaksi dummy
        if (Payment::count() === 0) {
            Payment::factory()
                ->count(30)
                ->create();

            Payment::factory()
                ->count(10)
                ->paid()
                ->create();

            Payment::factory()
                ->count(5)
                ->expired()
                ->create();

            Payment::factory()
                ->count(5)
                ->failed()
                ->create();
        }
    }
}
