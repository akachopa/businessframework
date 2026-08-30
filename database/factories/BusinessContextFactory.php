<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\BusinessContext;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessContext>
 */
class BusinessContextFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'context_data' => [
                'target_customers' => 'UMKM lokal',
                'customer_segments' => ['UMKM', 'Perusahaan lokal'],
                'products' => ['Layanan konsultasi'],
                'services' => ['Implementasi'],
                'current_challenges' => ['Penjualan tidak stabil'],
                'current_goals' => ['Meningkatkan retensi klien'],
                'current_priorities' => ['Perbaiki proses penjualan'],
            ],
            'effective_at' => now(),
            'updated_by' => User::factory(),
        ];
    }
}
