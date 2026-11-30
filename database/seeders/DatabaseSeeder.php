<?php
namespace Database\Seeders;
use App\Models\{Customer, Product};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Customer::firstOrCreate(['email'=>'billing@example.com'], ['name'=>'Example Studio', 'address'=>'Demo billing address']);
        Product::firstOrCreate(['name'=>'Website consultation'], ['price_cents'=>7500]);
        Product::firstOrCreate(['name'=>'Maintenance service'], ['price_cents'=>12000]);
    }
}
