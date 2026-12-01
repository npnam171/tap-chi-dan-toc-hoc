<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Chạy: php artisan migrate:fresh --seed
     * Tài khoản admin: admin@tapchi.vn / Admin@123
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            SettingSeeder::class,
            HeroSlideSeeder::class,
            PostSeeder::class,
            FeatureBannerSeeder::class,
        ]);
    }
}
