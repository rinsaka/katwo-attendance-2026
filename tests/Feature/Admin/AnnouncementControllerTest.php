<?php

namespace Tests\Feature\Admin;

use Illuminate\Support\Facades\DB;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Admin;

use Database\Seeders\AdminsTableSeeder;
use Database\Seeders\AnnouncementCategoriesTableSeeder;
use Database\Seeders\AnnouncementsTableSeeder;


class AnnouncementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_announcement_controller_test_as_admin()
    {
        $this->seed(AdminsTableSeeder::class);
        $this->seed(AnnouncementCategoriesTableSeeder::class);
        $this->seed(AnnouncementsTableSeeder::class);

        $admin = Admin::first();

        $announcement_ids = DB::table('announcements')->select('id')->orderBy('id')->get();
        $announcement_ids->prepend(0);  // 先頭に要素を追加（id と インデックスを同じにしたい）

        //
        // --- index --------------------------
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement')
                        ->assertSee('お知らせ一覧')
                        ->assertSee('published')
                        ->assertSee('preparing')
                        ->assertSee('演奏会')
                        ->assertSee('楽譜')
                        ->assertSee('音源')
                        ->assertSee('その他')
                        ->assertSee('お知らせを新規に');
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement?status=not_closed')
                        ->assertSee('お知らせ一覧')
                        ->assertSee('preparing')
                        ->assertSee('published')
                        ->assertSee('演奏会')
                        ->assertSee('楽譜')
                        ->assertSee('音源')
                        ->assertSee('その他')
                        ->assertSee('お知らせを新規に');
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement?status=published')
                        ->assertSee('お知らせ一覧')
                        ->assertSee('published')
                        ->assertSee('演奏会')
                        ->assertSee('楽譜')
                        ->assertSee('音源')
                        ->assertSee('その他')
                        ->assertSee('お知らせを新規に');
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement?status=preparing')
                        ->assertSee('お知らせ一覧')
                        ->assertSee('preparing')
                        ->assertSee('演奏会')
                        ->assertSee('楽譜')
                        ->assertSee('音源')
                        ->assertSee('その他')
                        ->assertSee('お知らせを新規に');
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement?status=closed')
                        ->assertSee('お知らせ一覧')
                        ->assertSee('closed')
                        ->assertSee('演奏会')
                        ->assertSee('楽譜')
                        ->assertSee('音源')
                        ->assertSee('その他')
                        ->assertSee('お知らせを新規に');
        //
        // --- create --------------------------
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement/create')
                        ->assertSee('お知らせ（管理者モード）')
                        ->assertSee('カテゴリ')
                        ->assertSee('内容')
                        ->assertSee('公開終了日')
                        ->assertSee('お知らせを新規投稿');
        //
        // --- store --------------------------
        //
        $response = $this->actingAs($admin, 'admin')
                        ->json('POST', '/admin/announcement', [
                            'category_id' => 1,
                            'announcement' => 'あいうえお',
                            'url' => null,
                            'starts_at' => null,
                            'ends_at' => null
                        ]);
        $response->assertRedirect('/admin/announcement');
        //
        // 公開開始と公開終了の関係が不正
        $response = $this->actingAs($admin, 'admin')
                        ->json('POST', '/admin/announcement', [
                            'category_id' => 1,
                            'announcement' => 'あいうえお',
                            'url' => null,
                            'starts_at' => '2026-12-01',
                            'ends_at' => '2026-11-29'
                        ]);
        $response->assertStatus(422);
        //
        // --- edit --------------------------
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement/' . $announcement_ids[1]->id . '/edit')
                        ->assertSee('お知らせ（管理者モード）')
                        ->assertSee('カテゴリ')
                        ->assertSee('内容')
                        ->assertSee('公開終了日')
                        ->assertSee('お知らせを更新');
        //
        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement/99a/edit')
                        ->assertRedirect('/admin/announcement');
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //

    }
}
