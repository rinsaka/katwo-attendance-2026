<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(UsersTableSeeder::class);
        $this->call(AdminsTableSeeder::class);
        $this->call(PlacesTableSeeder::class);
        $this->call(TimesTableSeeder::class);
        $this->call(PartsTableSeeder::class);
        $this->call(ActivitiesTableSeeder::class);
        $this->call(AttendancesTableSeeder::class);
        $this->call(MenusTableSeeder::class);
        $this->call(MailinfosTableSeeder::class);
        $this->call(AnnouncementCategoriesTableSeeder::class);
        $this->call(AnnouncementsTableSeeder::class);
    }
}
