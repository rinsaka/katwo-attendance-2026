<?php

namespace Tests\Feature\Admin;

use Illuminate\Support\Facades\DB;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Admin;

use Database\Seeders\AdminsTableSeeder;
use Database\Seeders\AnnouncementCategoriesTableSeeder;

class AnnouncementCategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_announcement_category_controller_test_as_admin()
    {
        $this->seed(AdminsTableSeeder::class);
        $this->seed(AnnouncementCategoriesTableSeeder::class);

        $admin = Admin::first();

        $response = $this->actingAs($admin, 'admin')
                        ->get('/admin/announcement_category')
                        ->assertSee('カテゴリ一覧')
                        ->assertSee('演奏会')
                        ->assertSee('ソート順序');
    }
}
