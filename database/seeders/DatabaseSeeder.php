<?php

namespace Database\Seeders;

use App\Models\Kasir;
use App\Models\Member;
use App\Models\Menu;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@coffee.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::query()->updateOrCreate([
            'email' => 'kasir@coffee.com',
        ], [
            'name' => 'Kasir Coffee',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
            'email_verified_at' => now(),
        ]);

        User::factory(8)->create();

        $kasirs = Kasir::factory(5)->create();
        $members = Member::factory(20)->create();

        $menuNames = [
            'Espresso', 'Americano', 'Cappuccino', 'Latte', 'Mocha',
            'Matcha Latte', 'Hazelnut Latte', 'Caramel Macchiato', 'Cold Brew', 'Affogato',
            'Vanilla Latte', 'Butterscotch Latte', 'Flat White', 'Piccolo', 'Caffe Miel',
            'Iced Shaken Espresso', 'Cafe au Lait', 'Chocolate Frappe', 'Irish Coffee', 'Signature Palm Sugar',
        ];

        foreach ($menuNames as $index => $menuName) {
            Menu::query()->updateOrCreate(
                ['nama_menu' => $menuName],
                ['harga' => 18000 + ($index * 2500)]
            );
        }

        $menus = Menu::query()->get();
        $service = app(TransactionService::class);

        for ($i = 0; $i < 50; $i++) {
            $transactionDate = fake()->dateTimeBetween('-45 days', 'now');
            $items = $menus->random(rand(1, 4))->map(function ($menu) {
                return [
                    'id_menu' => $menu->id_menu,
                    'qty' => rand(1, 3),
                    'diskon' => collect([0, 0, 2000, 3000, 5000])->random(),
                ];
            })->values()->all();

            $estimatedSubtotal = collect($items)->sum(function ($item) use ($menus) {
                $menu = $menus->firstWhere('id_menu', $item['id_menu']);

                return ($menu->harga * $item['qty']) - $item['diskon'];
            });
            $voucher = max(0, min(collect([0, 0, 5000, 10000])->random(), $estimatedSubtotal));
            $estimatedTotal = ($estimatedSubtotal * 1.11) - $voucher;
            $cash = ceil(max($estimatedTotal, 10000) / 1000) * 1000 + rand(0, 5) * 5000;

            $service->create([
                'id_kasir' => $kasirs->random()->id_kasir,
                'id_member' => rand(0, 100) <= 65 ? $members->random()->id_member : null,
                'voucher' => $voucher,
                'uang_tunai' => $cash,
                'tanggal_waktu' => $transactionDate,
                'items' => $items,
            ]);
        }
    }
}
