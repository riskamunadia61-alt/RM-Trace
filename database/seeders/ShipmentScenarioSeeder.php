<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShipmentScenario;

class ShipmentScenarioSeeder extends Seeder
{
    public function run(): void
    {
        ShipmentScenario::updateOrCreate(
            ['code' => 'A'],
            [
                'name' => 'Southeast Asia to Europe',
                'route' => 'Southeast Asia → Europe',
                'delay_threshold_hours' => 12,
                'primary_exception' => 'CUSTOMS_HOLD',
                'kpi_name' => 'On-Time Delivery Rate',
                'description' => 'Pengiriman dari Asia Tenggara menuju Eropa.',
                'is_active' => true,
            ]
        );

        ShipmentScenario::updateOrCreate(
            ['code' => 'B'],
            [
                'name' => 'Asia to North America',
                'route' => 'Asia → North America',
                'delay_threshold_hours' => 18,
                'primary_exception' => 'WEATHER_DELAY',
                'kpi_name' => 'Average Delay Duration',
                'description' => 'Pengiriman dari Asia menuju Amerika Utara.',
                'is_active' => true,
            ]
        );

        ShipmentScenario::updateOrCreate(
            ['code' => 'C'],
            [
                'name' => 'Southeast Asia to Australia',
                'route' => 'Southeast Asia → Australia',
                'delay_threshold_hours' => 24,
                'primary_exception' => 'DOCUMENTATION_ISSUE',
                'kpi_name' => 'Exception Resolution Time',
                'description' => 'Pengiriman dari Asia Tenggara menuju Australia.',
                'is_active' => true,
            ]
        );
    }
}
