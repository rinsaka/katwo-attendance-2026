<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 一旦中身を削除する
        DB::table('announcement_categories')->delete();

        DB::table('announcement_categories')->insert([
            'name' => '楽譜',
            'sort_order' => 20,
            'created_at' => '2026-11-28 17:47:01',
            'updated_at' => '2026-11-28 17:47:01',
        ]);

        DB::table('announcement_categories')->insert([
            'name' => '音源',
            'sort_order' => 30,
            'created_at' => '2026-11-28 17:47:02',
            'updated_at' => '2026-11-28 17:47:02',
        ]);

        DB::table('announcement_categories')->insert([
            'name' => '演奏会',
            'sort_order' => 10,
            'created_at' => '2026-11-28 17:47:03',
            'updated_at' => '2026-11-28 17:47:03',
        ]);

        DB::table('announcement_categories')->insert([
            'name' => 'その他',
            'sort_order' => 90,
            'created_at' => '2026-11-28 17:47:01',
            'updated_at' => '2026-11-28 17:47:01',
        ]);
    }
}
