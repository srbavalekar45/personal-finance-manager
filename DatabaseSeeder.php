<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // name => [type, bucket, monthly budget]
        $categories = [
            'Salary' => ['income', null, null],
            'Freelance' => ['income', null, null],
            'Rent' => ['expense', 'need', 12000],
            'Groceries' => ['expense', 'need', 5000],
            'Utilities' => ['expense', 'need', 2200],
            'Transport' => ['expense', 'need', 3000],
            'Health' => ['expense', 'need', 1500],
            'Dining out' => ['expense', 'want', 3500],
            'Shopping' => ['expense', 'want', 3000],
            'Entertainment' => ['expense', 'want', 1800],
            'SIP investment' => ['expense', 'saving', 7000],
            'Emergency fund' => ['expense', 'saving', 3000],
        ];

        $ids = [];
        foreach ($categories as $name => [$type, $bucket, $budget]) {
            $category = Category::create(compact('name', 'type', 'bucket'));
            $ids[$name] = $category->id;

            if ($budget !== null) {
                foreach (range(7, 12) as $m) {
                    Budget::create(['category_id' => $category->id, 'month' => sprintf('2026-%02d', $m), 'amount' => $budget]);
                }
            }
        }

        // Illustrative data, not real bank records.
        $handle = fopen(database_path('data/sample_transactions.csv'), 'r');
        fgetcsv($handle);
        while (($row = fgetcsv($handle)) !== false) {
            [$date, $category, $description, $amount, $method] = $row;
            Transaction::create([
                'category_id' => $ids[$category],
                'date' => $date,
                'description' => $description,
                'amount' => $amount,
                'payment_method' => $method,
            ]);
        }
        fclose($handle);
    }
}
