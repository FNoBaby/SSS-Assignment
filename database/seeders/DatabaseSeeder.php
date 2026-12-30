<?php

namespace Database\Seeders;

use App\Models\Build;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Categories
        $cpu = Category::create(['name' => 'CPU']);
        $motherboard = Category::create(['name' => 'Motherboard']);
        $ram = Category::create(['name' => 'RAM']);

        // Components (sample prices in cents)
        $ryzen7600 = $cpu->components()->create(['name' => 'AMD Ryzen 5 7600', 'price_cents' => 18900, 'socket' => 'AM5']);
        $cpu->components()->create(['name' => 'AMD Ryzen 7 5700X', 'price_cents' => 14900, 'socket' => 'AM4']);

        $b650 = $motherboard->components()->create(['name' => 'B650 motherboard', 'price_cents' => 15900, 'socket' => 'AM5']);
        $motherboard->components()->create(['name' => 'B550 motherboard', 'price_cents' => 10900, 'socket' => 'AM4']);

        $ram32 = $ram->components()->create(['name' => '32 GB DDR5 kit', 'price_cents' => 9500]);
        $ram->components()->create(['name' => '16 GB DDR4 kit', 'price_cents' => 4500]);

        // Complete build with matching sockets
        $workstation = Build::create(['name' => 'Studio workstation']);
        $workstation->buildItems()->create(['component_id' => $ryzen7600->id]);
        $workstation->buildItems()->create(['component_id' => $b650->id]);
        $workstation->buildItems()->create(['component_id' => $ram32->id]);

        // Draft build with only a CPU
        $spare = Build::create(['name' => 'Spare PC']);
        $spare->buildItems()->create(['component_id' => $ryzen7600->id]);
    }
}
