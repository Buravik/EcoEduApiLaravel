<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Language;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class LanguageTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('languages')->truncate();
        Language::create([
            'code' => 'uz',
            'native_name' => 'Oʻzbekcha',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Language::create([
            'code' => 'ru',
            'native_name' => 'Русский',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Language::create([
            'code' => 'en',
            'native_name' => 'English',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
