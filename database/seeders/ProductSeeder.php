<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        if (!file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        Storage::disk('public')->makeDirectory('images');

        $shawarma = Category::firstOrCreate(['category_name' => 'Шаурма'], ['delet' => 0]);
        $snacks   = Category::firstOrCreate(['category_name' => 'Закуски'], ['delet' => 0]);
        $juices   = Category::firstOrCreate(['category_name' => 'Соки'], ['delet' => 0]);
        $coffee   = Category::firstOrCreate(['category_name' => 'Кофе'], ['delet' => 0]);
        $desserts = Category::firstOrCreate(['category_name' => 'Десерты'], ['delet' => 0]);

        $products = [
            // Шаурма
            [
                'category_id'  => $shawarma->id,
                'name_product' => 'Сырная шаурма',
                'description'  => 'Сочное куриное филе, расплавленный сыр чеддер, свежие овощи и сливочно-сырный соус в хрустящем лаваше.',
                'price'        => 260,
                'file'         => 'cheesy_shawarma.png',
            ],
            [
                'category_id'  => $shawarma->id,
                'name_product' => 'Острая шаурма',
                'description'  => 'Обжаренная курочка, перец халапеньо, свежие томаты, капуста и пикантный острый соус в тонком лаваше.',
                'price'        => 250,
                'file'         => 'spicy.jpeg',
            ],
            [
                'category_id'  => $shawarma->id,
                'name_product' => 'Шаурма с люля',
                'description'  => 'Классическая шаурма с нежным мясом люля говядины, свежими огурцами, помидорами, капустой и фирменным чесночным соусом.',
                'price'        => 230,
                'file'         => 'lula.png',
            ],
            [
                'category_id'  => $shawarma->id,
                'name_product' => 'Фирменная шаурма',
                'description'  => 'Увеличенная порция куриного филе на гриле, маринованные огурчики, свежие овощи, картофель фри и секретный соус шефа.',
                'price'        => 290,
                'file'         => 'signature_shawarma.png',
            ],
            [
                'category_id'  => $shawarma->id,
                'name_product' => 'Шаурма Цезарь',
                'description'  => 'Куриное филе, хрустящий салат айсберг, томаты черри, сыр пармезан и классический соус Цезарь в лаваше.',
                'price'        => 270,
                'file'         => 'caesar_shawarma.png',
            ],

            // Закуски
            [
                'category_id'  => $snacks->id,
                'name_product' => 'Картошка фри',
                'description'  => 'Хрустящий золотистый картофель фри, обжаренный до идеальной корочки с щепоткой морской соли.',
                'price'        => 130,
                'file'         => 'potato_free.jpg',
            ],
            [
                'category_id'  => $snacks->id,
                'name_product' => 'Стрипсы',
                'description'  => 'Нежные кусочки куриного филе в хрустящей пряной панировке.',
                'price'        => 190,
                'file'         => 'stripses.png',
            ],
            [
                'category_id'  => $snacks->id,
                'name_product' => 'Сырные палочки',
                'description'  => 'Тягучий расплавленный сыр в золотистой хрустящей корочке.',
                'price'        => 180,
                'file'         => 'cheese_sticks.png',
            ],

            // Соки
            [
                'category_id'  => $juices->id,
                'name_product' => 'Яблочный сок',
                'description'  => 'Освежающий натуральный сок из спелых зелёных и красных яблок.',
                'price'        => 110,
                'file'         => 'apple.jpg',
            ],
            [
                'category_id'  => $juices->id,
                'name_product' => 'Виноградный сок',
                'description'  => 'Насыщенный сладкий сок из отборного тёмного винограда.',
                'price'        => 110,
                'file'         => 'grape.png',
            ],
            [
                'category_id'  => $juices->id,
                'name_product' => 'Апельсиновый сок',
                'description'  => 'Яркий цитрусовый сок с лёгкой кислинкой из спелых апельсинов.',
                'price'        => 120,
                'file'         => 'orange.jpg',
            ],
            [
                'category_id'  => $juices->id,
                'name_product' => 'Мультифрукт',
                'description'  => 'Витаминный микс тропических фруктов: манго, ананаса, маракуйи и апельсина.',
                'price'        => 110,
                'file'         => 'multifruit.png',
            ],

            // Кофе
            [
                'category_id'  => $coffee->id,
                'name_product' => 'Латте',
                'description'  => 'Мягкий кофейный напиток на основе эспрессо с большой порцией нежного вспененного молока.',
                'price'        => 170,
                'file'         => 'latte.jpg',
            ],
            [
                'category_id'  => $coffee->id,
                'name_product' => 'Капучино',
                'description'  => 'Классический баланс насыщенного эспрессо, горячего молока и воздушной молочной пенки.',
                'price'        => 160,
                'file'         => 'cappuccino.jpg',
            ],
            [
                'category_id'  => $coffee->id,
                'name_product' => 'Американо',
                'description'  => 'Ароматный чёрный кофе из свежемолотых зёрен арабики с мягким вкусом.',
                'price'        => 130,
                'file'         => 'americano.jpg',
            ],

            // Десерты
            [
                'category_id'  => $desserts->id,
                'name_product' => 'Маффин',
                'description'  => 'Нежный воздушный кекс с шоколадными каплями и мягкой серединкой.',
                'price'        => 120,
                'file'         => 'muffin.jpg',
            ],
            [
                'category_id'  => $desserts->id,
                'name_product' => 'Пончик ягодный',
                'description'  => 'Пышный донат с ягодной начинкой, покрытый нежной розовой глазурью.',
                'price'        => 110,
                'file'         => 'berry_donut.jpg',
            ],
            [
                'category_id'  => $desserts->id,
                'name_product' => 'Пончик шоколадный',
                'description'  => 'Мягкий пончик в глазури из молочного шоколада с шоколадной посыпкой.',
                'price'        => 110,
                'file'         => 'chocolate_donut.jpg',
            ],
            [
                'category_id'  => $desserts->id,
                'name_product' => 'Ванильное мороженое',
                'description'  => 'Классический сливочный пломбир с натуральным ароматом ванили.',
                'price'        => 130,
                'file'         => 'vanilla.jpg',
            ],
            [
                'category_id'  => $desserts->id,
                'name_product' => 'Фисташковое мороженое',
                'description'  => 'Нежное сливочное мороженое с насыщенным вкусом обжаренной фисташки.',
                'price'        => 150,
                'file'         => 'pistachio_icecream.jpg',
            ],
        ];

        foreach ($products as $item) {
            $sourcePath = database_path('seeders/images/' . $item['file']);

            if (File::exists($sourcePath)) {
                Storage::disk('public')->put('images/' . $item['file'], File::get($sourcePath));
            }

            Product::updateOrCreate(
                ['name_product' => $item['name_product']],
                [
                    'category_id'  => $item['category_id'],
                    'name_product' => $item['name_product'],
                    'description'  => $item['description'],
                    'price'        => $item['price'],
                    'img_product'  => 'storage/images/' . $item['file'],
                    'delet'        => 0,
                ]
            );
        }
    }
}

