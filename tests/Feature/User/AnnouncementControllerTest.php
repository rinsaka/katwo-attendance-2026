<?php

namespace Tests\Feature\User;

use Illuminate\Support\Facades\DB;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\User;

use Database\Seeders\UsersTableSeeder;
use Database\Seeders\AdminsTableSeeder;
use Database\Seeders\PlacesTableSeeder;
use Database\Seeders\TimesTableSeeder;
use Database\Seeders\PartsTableSeeder;
use Database\Seeders\ActivitiesTableSeeder;
use Database\Seeders\MenusTableSeeder;
use Database\Seeders\AttendancesTableSeeder;
use Database\Seeders\MailinfosTableSeeder;
use Database\Seeders\AnnouncementCategoriesTableSeeder;
use Database\Seeders\AnnouncementsTableSeeder;


class AnnouncementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_announcement_with_seed(): void
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(AdminsTableSeeder::class);
        $this->seed(PlacesTableSeeder::class);
        $this->seed(TimesTableSeeder::class);
        $this->seed(PartsTableSeeder::class);
        $this->seed(ActivitiesTableSeeder::class);
        $this->seed(MenusTableSeeder::class);
        $this->seed(AttendancesTableSeeder::class);
        $this->seed(MailinfosTableSeeder::class);
        $this->seed(AnnouncementCategoriesTableSeeder::class);
        $this->seed(AnnouncementsTableSeeder::class);

        $user = User::where('login_id', 'user_a')->first();

        //
        $response = $this->actingAs($user)
                        ->get('/announcement')
                        ->assertSee('お知らせ')
                        ->assertSee('演奏会')
                        ->assertSee('中ホール')
                        ->assertSee('楽譜です')
                        ->assertSee('音源')
                        ->assertSee('その他のお知らせ');
        //
    }
}
