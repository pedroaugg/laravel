<?php

namespace Database\Seeders;

use App\Models\Moviments;
use App\Models\Products;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $user1 = new User();
        $user2 = new User();
        $user3 = new User();

        $user1-> name = "Test";
        $user2-> name = "Test";
        $user3-> name = "Test";
        
        $user1-> email = "test1@gmail.com";
        $user2-> email = "test2@gmail.com";
        $user3-> email = "test3@gmail.com";

        $user1-> password = Hash::make('123456');
        $user2-> password = Hash::make('123456');
        $user3-> password = Hash::make('123456');

        $user1->save();
        $user2->save();
        $user3->save();

        $products1 = new Products();
        $products1->name = 'Produto 1';
        $products1->description = 'Descrição Produto 3';
        $products1->brand = 'Marca Produto 1';
        $products1->model = 'Modelo Produto 1';
        $products1->material = 'Material Produto 1';
        $products1->size = 'Tamanho Produto 1';
        $products1->weigth = '1.1';
        $products1->voltage = '220V';
        $products1->stock = 90;
        $products1->stock_min_limit = 5;
        $products1->save();

        $products2 = new Products();
        $products2->name = 'Produto 2';
        $products2->description = 'Descrição Produto 2';
        $products2->brand = 'Marca Produto 2';
        $products2->model = 'Modelo Produto 2';
        $products2->material = 'Material Produto 2';
        $products2->size = 'Tamanho Produto 2';
        $products2->weigth = '1.1';
        $products2->voltage = '220V';
        $products2->stock = 90;
        $products2->stock_min_limit = 15;
        $products2->save();

        $products3 = new Products();
        $products3->name = 'Produto 3';
        $products3->description = 'Descrição Produto 3';
        $products3->brand = 'Marca Produto 3';
        $products3->model = 'Modelo Produto 3';
        $products3->material = 'Material Produto 3';
        $products3->size = 'Tamanho Produto 3';
        $products3->weigth = '1.1';
        $products3->voltage = '220V';
        $products3->stock = 90; 
        $products3->stock_min_limit = 5;
        $products3->save();

        $moviments1 = new Moviments();
        $moviments1->type = 'IN';
        $moviments1->date = '2025-11-2025';
        $moviments1->amount = 10;
        $moviments1->product()->associate($products1);
        $moviments1->user()->associate($user1);
        $moviments1->save();

        $moviments2 = new Moviments();
        $moviments2->type = 'OUT';
        $moviments2->date = '2025-11-2025';
        $moviments2->amount = 10;
        $moviments2->product()->associate($products1);
        $moviments2->user()->associate($user1);
        $moviments2->save();

        $moviments3 = new Moviments();
        $moviments3->type = 'IN';
        $moviments3->date = '2025-11-2025';
        $moviments3->amount = 10;
        $moviments3->product()->associate($products1);
        $moviments3->user()->associate($user1);
        $moviments3->save();
    

    }
}