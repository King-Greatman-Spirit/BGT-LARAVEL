<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Schema::disableForeignKeyConstraints();

        User::factory()->create([
            // 'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->call(UsersTableSeeder::class);
        $this->call(AuthorsTableSeeder::class);
        $this->call(ArticlesTableSeeder::class);
        $this->call(AwardsTableSeeder::class);
        $this->call(CitiesTableSeeder::class);
        $this->call(ClientsTableSeeder::class);
        $this->call(CompanyDetailsTableSeeder::class);
        $this->call(CompanyLocationsTableSeeder::class);
        $this->call(CompanyProfilesTableSeeder::class);
        $this->call(CountriesTableSeeder::class);
        $this->call(FaqCategoriesTableSeeder::class);
        $this->call(FaqQuestionsTableSeeder::class);
        $this->call(GalleryItemsTableSeeder::class);
        $this->call(LeadsTableSeeder::class);
        $this->call(ManagersTableSeeder::class);
        $this->call(NewslettersTableSeeder::class);
        $this->call(PartnersTableSeeder::class);
        $this->call(ProjectsTableSeeder::class);
        $this->call(ProjectImagesTableSeeder::class);
        $this->call(RecognitionsTableSeeder::class);
        $this->call(ServicesTableSeeder::class);
        $this->call(ServiceProcessesTableSeeder::class);
        $this->call(StaffTableSeeder::class);
        $this->call(StatesTableSeeder::class);
        $this->call(TestimonialsTableSeeder::class);
        $this->call(CaseStudiesTableSeeder::class);

        Schema::enableForeignKeyConstraints();
    }
}
