<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Kategori pemasukan
        $incomeCategories = [
            ['name' => 'Saldo Awal', 'icon' => 'wallet'],
            ['name' => 'Uang Saku', 'icon' => 'banknote'],
            ['name' => 'Gaji', 'icon' => 'briefcase'],
            ['name' => 'Freelance', 'icon' => 'laptop'],
            ['name' => 'Beasiswa', 'icon' => 'graduation-cap'],
            ['name' => 'Hadiah', 'icon' => 'gift'],
            ['name' => 'Lainnya', 'icon' => 'ellipsis'],
        ];

        // Kategori pengeluaran
        $expenseCategories = [
            ['name' => 'Makanan dan Minuman', 'icon' => 'utensils'],
            ['name' => 'Transportasi', 'icon' => 'bike'],
            ['name' => 'Pendidikan', 'icon' => 'graduation-cap'],
            ['name' => 'Internet dan Pulsa', 'icon' => 'wifi'],
            ['name' => 'Belanja', 'icon' => 'shopping-bag'],
            ['name' => 'Hiburan', 'icon' => 'gamepad-2'],
            ['name' => 'Kesehatan', 'icon' => 'heart-pulse'],
            ['name' => 'Tagihan', 'icon' => 'receipt'],
            ['name' => 'Tempat Tinggal', 'icon' => 'house'],
            ['name' => 'Lainnya', 'icon' => 'ellipsis'],
        ];

        DB::transaction(function () use (
            $incomeCategories,
            $expenseCategories
        ) {
            $this->seedCategories($incomeCategories, 'income');
            $this->seedCategories($expenseCategories, 'expense');
        });
    }

    private function seedCategories(
        array $categories,
        string $type
    ): void {
        foreach ($categories as $category) {
            Category::updateOrCreate(
                [
                    'name' => $category['name'],
                    'type' => $type,
                ],
                [
                    'icon' => $category['icon'],
                ]
            );
        }
    }
}
