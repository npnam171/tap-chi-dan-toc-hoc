<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Theo thiết kế, chân trang luôn hiện "Địa chỉ tòa soạn" (chỉ khi chưa từng bật/tắt trong Cài đặt). */
return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'address' => 'Tầng 9, Tòa A, số 1 Liễu Giai, phường Ngọc Hà, Hà Nội',
            'show_address' => '1',
        ];

        foreach ($defaults as $key => $value) {
            $row = DB::table('settings')->where('key', $key)->first();

            if (! $row) {
                DB::table('settings')->insert(['key' => $key, 'value' => $value]);
            } elseif ($key === 'address' && blank($row->value)) {
                DB::table('settings')->where('key', $key)->update(['value' => $value]);
            } elseif ($key === 'show_address' && $row->value === null) {
                DB::table('settings')->where('key', $key)->update(['value' => $value]);
            }
        }

        cache()->forget(Setting::CACHE_KEY);
    }

    public function down(): void
    {
    }
};
