<?php
namespace Database\Seeders;

use App\Models\{CafeProfile, Category, Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Staff Cali', 'email' => 'staff@cali.test', 'password' => Hash::make('password123'), 'role' => 'staff']);
        User::create(['name' => 'Customer Demo', 'email' => 'customer@cali.test', 'password' => Hash::make('password123'), 'role' => 'customer']);
        CafeProfile::create([
            'name' => 'Cali Social Area',
            'description' => 'Ruang untuk bertemu, berbincang, dan menikmati kopi yang diseduh dengan sepenuh hati.',
            'address' => 'Jl. Contoh No. 1, Tangerang, Banten',
            'opening_hours' => 'Setiap hari, 09.00 - 22.00 WIB',
            'phone' => '0812-0000-0000', 'email' => 'hello@calisocialarea.test', 'instagram' => '@calisocialarea',
        ]);
        foreach (range(1, 10) as $n) \App\Models\CafeTable::create(['number' => (string) $n, 'token' => \Illuminate\Support\Str::random(24)]);
        $cats = collect(['Coffee', 'Non-Coffee', 'Food', 'Snack'])->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n])->id]);
        $items = [
            ['Coffee', 'Cali Signature Latte', 'Espresso, susu segar, dan gula aren.', 28000, 1],
            ['Coffee', 'Americano', 'Espresso dengan air panas, bersih dan tegas.', 22000, 0],
            ['Coffee', 'Cappuccino', 'Espresso dengan susu berbusa lembut.', 26000, 1],
            ['Non-Coffee', 'Matcha Latte', 'Matcha dengan susu segar.', 28000, 0],
            ['Non-Coffee', 'Chocolate', 'Cokelat pekat dengan susu.', 25000, 0],
            ['Food', 'Chicken Rice Bowl', 'Nasi, ayam saus teriyaki, sayur.', 35000, 1],
            ['Food', 'Spaghetti Aglio Olio', 'Pasta dengan bawang putih dan cabai.', 38000, 0],
            ['Snack', 'French Fries', 'Kentang goreng renyah.', 20000, 0],
            ['Snack', 'Croissant', 'Croissant mentega, dipanggang pagi hari.', 24000, 1],
        ];
        foreach ($items as [$c, $n, $d, $p, $b]) {
            Product::create(['category_id' => $cats[$c], 'name' => $n, 'description' => $d, 'price' => $p, 'stock' => 30, 'is_best_seller' => $b]);
        }
    }
}
