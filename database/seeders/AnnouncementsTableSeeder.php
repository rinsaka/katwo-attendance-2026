<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 一旦中身を削除する
        DB::table('announcements')->delete();

        DB::table('announcements')->insert([
            'announcement_category_id' => 3,
            'announcement' => '次の演奏会は2026年11月15日（日）神戸文化ホール中ホールです。',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => '2026-11-15 23:59:59',
            'created_at' => '2025-11-28 18:17:01',
            'updated_at' => '2025-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 3,
            'announcement' => '次の演奏会は20xx年xx月xx日（日）神戸文化ホール中ホールです。',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 1,
            'announcement' => '20xx年演奏会の楽譜です',
            'url' => 'https://rinsaka.com/rinsaka/',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 2,
            'announcement' => '20xx年演奏会の音源です',
            'url' => 'https://rinsaka.com/rinsaka/public.html',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);


        DB::table('announcements')->insert([
            'announcement_category_id' => 4,
            'announcement' => 'その他のお知らせ1',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 4,
            'announcement' => 'その他のお知らせ3',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);



        DB::table('announcements')->insert([
            'announcement_category_id' => 4,
            'announcement' => 'その他のお知らせ4',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => '2026-11-01 23:59:59',
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 4,
            'announcement' => 'その他のお知らせ4',
            'starts_at' => '2025-11-28 00:00:00',
            'ends_at' => null,
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);

        DB::table('announcements')->insert([
            'announcement_category_id' => 4,
            'announcement' => 'その他のお知らせ5',
            'starts_at' => '2040-11-28 00:00:00',
            'ends_at' => '2040-11-29 23:59:00',
            'created_at' => '2026-11-28 18:17:01',
            'updated_at' => '2026-11-28 18:17:01'
        ]);
    }
}
