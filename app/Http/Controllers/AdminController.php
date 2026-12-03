<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Addon;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Point;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function category()
    {
        $categories = Category::orderBy('delet', 'asc')->orderByDesc('id')->get();
        return view('admin.categories', compact('categories'));
    }

    public function form_category()
    {
        return view('admin.form_add_cat');
    }

    public function add_category(Request $request)
    {
        $request->validate(
            [
                'category_name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[а-яёА-ЯЁ\s\-]+$/u',
                    'unique:categories,category_name',
                ],
            ],
            [
                'required' => 'Данное поле должно быть заполнено',
                'min' => 'Минимальное количество символов для имени категории — 3',
                'max' => 'Максимальное количество символов для имени категории — 100',
                'unique' => 'Такое имя категории уже существует',
                'regex' => 'Имя категории не соответствует шаблону. Доступно: кириллица, пробелы, дефис',
            ]
        );

        Category::create([
            'category_name' => $request->category_name,
            'delet' => 0,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Категория успешно добавлена!');
    }

    public function edit_category($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.form_edit_cat', compact('category'));
    }

    public function update_category(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate(
            [
                'category_name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[а-яёА-ЯЁ\s\-]+$/u',
                    Rule::unique('categories', 'category_name')->ignore($category->id),
                ],
            ],
            [
                'required' => 'Данное поле должно быть заполнено',
                'min' => 'Минимальное количество символов для имени категории — 3',
                'max' => 'Максимальное количество символов для имени категории — 100',
                'unique' => 'Такое имя категории уже существует',
                'regex' => 'Имя категории не соответствует шаблону. Доступно: кириллица, пробелы, дефис',
            ]
        );

        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Категория успешно обновлена!');
    }

    public function delete_category($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['delet' => 1]);

        Product::where('category_id', $category->id)->update(['delet' => 1]);
        Addon::where('category_id', $category->id)->update(['delet' => 1]);

        return redirect()->route('admin.categories')->with('success', 'Категория перемещена в удаленные!');
    }

    public function restore_category($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['delet' => 0]);

        Product::where('category_id', $category->id)->update(['delet' => 0]);
        Addon::where('category_id', $category->id)->update(['delet' => 0]);

        return redirect()->route('admin.categories')->with('success', 'Категория успешно восстановлена!');
    }

    public function point()
    {
        $points = DB::table('points')
            ->leftJoin('orders', 'points.id', '=', 'orders.point_id')
            ->leftJoin('reviews', 'orders.id', '=', 'reviews.order_id')
            ->select(
                'points.*',
                DB::raw('ROUND(AVG(reviews.evaluation)) as avg_evaluation'),
                DB::raw('COUNT(reviews.id) as reviews_count')
            )
            ->groupBy('points.id')
            ->orderBy('points.delet', 'asc')
            ->orderByDesc('points.id')
            ->get();

        $reviewsByPoint = DB::table('reviews')
            ->join('orders', 'reviews.order_id', '=', 'orders.id')
            ->select('reviews.*', 'orders.point_id')
            ->orderByDesc('reviews.id')
            ->get()
            ->groupBy('point_id');

        foreach ($points as $point) {
            $point->reviews = $reviewsByPoint->get($point->id, collect());
        }

        return view('admin.points', compact('points'));
    }

    public function form_point()
    {
        return view('admin.form_add_point');
    }

    public function add_point(Request $request)
    {
        $validated = $request->validate([
            'point_address' => 'required|string|min:5|max:255|unique:points,address',
            'admin_phone' => [
                'required',
                'string',
                'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
                'unique:points,phone_admin',
            ],
        ], [
            'point_address.required' => 'Данное поле должно быть заполнено',
            'point_address.min' => 'Минимальная длина адреса — 5 символов',
            'point_address.max' => 'Максимальная длина адреса — 255 символов',
            'point_address.unique' => 'Такой адрес точки уже занят',
            'admin_phone.required' => 'Введите номер телефона администратора',
            'admin_phone.regex' => 'Номер телефона должен быть в формате +7 (999) 123-45-67',
            'admin_phone.unique' => 'Этот номер телефона уже привязан к другой точке',
        ]);

        Point::create([
            'address' => $validated['point_address'],
            'phone_admin' => $validated['admin_phone'],
            'delet' => 0,
        ]);

        return redirect()->route('admin.points')->with('success', 'Точка успешно добавлена!');
    }

    public function edit_point($id)
    {
        $point = Point::findOrFail($id);
        return view('admin.form_edit_point', compact('point'));
    }

    public function update_point(Request $request, $id)
    {
        $point = Point::findOrFail($id);

        $validated = $request->validate([
            'point_address' => 'required|string|min:5|max:255|unique:points,address,' . $point->id,
            'admin_phone'   => [
                'required',
                'string',
                'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
                'unique:points,phone_admin,' . $point->id,
            ],
        ], [
            'point_address.required' => 'Данное поле должно быть заполнено',
            'point_address.min' => 'Минимальная длина адреса — 5 символов',
            'point_address.max' => 'Максимальная длина адреса — 255 символов',
            'point_address.unique' => 'Такой адрес точки уже занят',
            'admin_phone.required' => 'Введите номер телефона администратора',
            'admin_phone.regex' => 'Номер телефона должен быть в формате +7 (999) 123-45-67',
            'admin_phone.unique' => 'Этот номер телефона уже привязан к другой точке',
        ]);

        $point->update([
            'address'     => $validated['point_address'],
            'phone_admin' => $validated['admin_phone'],
        ]);

        return redirect()->route('admin.points')->with('success', 'Точка успешно обновлена!');
    }

    public function delete_point($id)
    {
        $point = Point::findOrFail($id);
        $point->update(['delet' => 1]);

        return redirect()->route('admin.points')->with('success', 'Точка закрыта (перемещена в удаленные)!');
    }

    public function restore_point($id)
    {
        $point = Point::findOrFail($id);
        $point->update(['delet' => 0]);

        return redirect()->route('admin.points')->with('success', 'Точка успешно восстановлена!');
    }

    public function addons()
    {
        $addons = DB::table('addons')
            ->join('categories', 'addons.category_id', '=', 'categories.id')
            ->select('addons.*', 'categories.category_name')
            ->orderBy('addons.delet', 'asc')
            ->orderByDesc('addons.id')
            ->get();

        return view('admin.addons', compact('addons'));
    }

    public function form_addon()
    {
        $categories = Category::where('delet', 0)->get();
        return view('admin.form_add_addon', compact('categories'));
    }

    public function add_addon(Request $request)
    {
        $request->validate(
            [
                'name_addon' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    'regex:/^[а-яёА-ЯЁ\s\-]+$/u',
                    'unique:addons,name_addon',
                ],
                'category_id' => [
                    'required',
                    'integer',
                    'exists:categories,id',
                ],
            ],
            [
                'required' => 'Данное поле должно быть заполнено',
                'name_addon.min' => 'Минимальное количество символов для имени дополнения — 3',
                'name_addon.max' => 'Максимальное количество символов для имени дополнения — 100',
                'name_addon.unique' => 'Такое имя дополнения уже существует',
                'name_addon.regex' => 'Поле не соответствует шаблону: кириллица, пробелы и дефис',
                'category_id.exists' => 'Выбрана несуществующая категория',
        ]);

        Addon::create([
            'name_addon' => $request->name_addon,
            'category_id' => $request->category_id,
            'delet' => 0,
        ]);

        return redirect()->route('admin.addons')->with('success', 'Дополнение успешно добавлено!');
    }
    public function edit_addon($id)
    {
        $addon = Addon::findOrFail($id);
        $categories = Category::where('delet', 0)->get();

        return view('admin.form_edit_addon', compact('addon', 'categories'));
    }

    public function update_addon(Request $request, $id)
    {
        $addon = Addon::findOrFail($id);
        $request->validate([
            'name_addon' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[а-яёА-ЯЁ\s-]+$/u',
                Rule::unique('addons', 'name_addon')->ignore($addon->id),
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ],
        [
            'required' => 'Данное поле должно быть заполнено',
            'name_addon.min' => 'Минимальное количество символов для имени дополнения — 3',
            'name_addon.max' => 'Максимальное количество символов для имени дополнения — 100',
            'name_addon.unique' => 'Такое имя дополнения уже существует',
            'name_addon.regex' => 'Поле не соответствует шаблону: кириллица, пробелы и дефис',
            'category_id.exists' => 'Выбрана несуществующая категория',
        ]
        );

        $addon->update([
            'name_addon'  => $request->name_addon,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.addons')->with('success', 'Дополнение успешно обновлено!');
    }
    public function delete_addon($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->update(['delet' => 1]);

        return redirect()->route('admin.addons')->with('success', 'Дополнение перемещено в удаленные!');
    }

    public function restore_addon($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->update(['delet' => 0]);

        return redirect()->route('admin.addons')->with('success', 'Дополнение успешно восстановлено!');
    }

    public function employee()
    {
        $users = DB::table('users')
        ->join('points', 'users.point_id', '=', 'points.id')
        ->where('users.role', '=', Role::EMPLOYEE->value)
        ->select('users.*', 'points.address as point_address')
        ->orderByDesc('users.id')
        ->get();

        return view('admin.employee', compact('users'));
    }

    public function form_employee()
    {
        $points = Point::where('delet', 0)->get();

        return view('admin.form_add_employee', compact('points'));
    }

    public function add_employee(Request $request)
    {
        $request->validate(
        [
            'name' => [
                'required',
                'string',
                'min:5',
                'max:250',
                'regex:/^[а-яёА-ЯЁ\s-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:60',
                'confirmed',
                'regex:/^[0-9a-zA-Z.,?!~@&*;:]+$/',
            ],
            'point_id' => [
                'required',
                'integer',
                'exists:points,id',
            ],
        ],
        [
        'required' => 'Данное поле должно быть заполнено',
        'name.max' => 'Максимальное количество символов для имени — 250',
        'name.min' => 'Минимальное количество символов для имени — 5',
        'name.regex' => 'Поле не соответствует шаблону: кириллица, пробелы и дефис',
        'email.email' => 'Поле должно хранить корректную электронную почту',
        'email.unique' => 'Такая электронная почта уже занята',
        'password.max' => 'Максимальное количество символов для пароля — 60',
        'password.min' => 'Минимальное количество символов для пароля — 8',
        'password.confirmed' => 'Пароли не совпадают',
        'password.regex' => 'Поле не соответствует шаблону: латинские буквы, числа и символы (.,?!:;~@&*)',
        'point_id.exists' => 'Выбрана несуществующая точка продажи',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'point_id' => $request->point_id,
            'status_id' => 1,
            'delet' => 0,
            'role' => Role::EMPLOYEE->value,
        ]);
        return redirect()->route('admin.employee')->with('success', 'Сотрудник успешно добавлен!');
    }

    public function edit_employee($id)
    {
        $employee = User::findOrFail($id);
        $points = Point::where('delet', 0)->get();

        return view('admin.form_edit_employee', compact('employee', 'points'));
    }

    public function update_employee(Request $request, $id)
    {
        $employee = User::findOrFail($id);
        $request->validate(
        [
            'name' => [
                'required',
                'string',
                'min:5',
                'max:250',
                'regex:/^[а-яёА-ЯЁ\s-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:60',
                'confirmed',
                'regex:/^[0-9a-zA-Z.,?!~@&*;:]+$/',
            ],
            'point_id' => [
                'required',
                'integer',
                'exists:points,id',
            ],
        ],
        [
            'required' => 'Данное поле должно быть заполнено',
            'name.max' => 'Максимальное количество символов для имени — 250',
            'name.min' => 'Минимальное количество символов для имени — 5',
            'name.regex' => 'Поле не соответствует шаблону: кириллица, пробелы и дефис',
            'email.email' => 'Поле должно хранить корректную электронную почту',
            'email.unique' => 'Такая электронная почта уже занята',
            'password.max' => 'Максимальное количество символов для пароля — 60',
            'password.min' => 'Минимальное количество символов для пароля — 8',
            'password.confirmed' => 'Пароли не совпадают',
            'password.regex' => 'Поле не соответствует шаблону: латинские буквы, числа и символы (.,?!:;~@&*)',
            'point_id.exists' => 'Выбрана несуществующая точка продажи',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'point_id' => $request->point_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);
        return redirect()->route('admin.employee')->with('success', 'Сотрудник успешно обновлен!');
    }

    public function delete_employee($id)
    {
        $employee = User::findOrFail($id);
        $employee->update([
            'status_id' => 2,
        ]);

        return redirect()->route('admin.employee')->with('success', 'Сотрудник уволен!');
    }

    public function restore_employee($id)
    {
        $employee = User::findOrFail($id);
        $employee->update([
            'status_id' => 1,
        ]);
        return redirect()->route('admin.employee')->with('success', 'Сотрудник восстановлен!');
    }

    public function product()
    {
        $products = DB::table('products')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->select('products.*', 'categories.category_name as category_name')
        ->orderBy('products.delet', 'asc')
        ->orderByDesc('products.id')
        ->get();

        return view('admin.products', compact('products'));
    }

    public function form_product()
    {
        $categories = Category::where('delet', 0)->get();
        return view('admin.form_add_product', compact('categories'));
    }

    public function add_product(Request $request)
        {
        $request->validate([
            'name_product' => [
                'required',
                'string',
                'min:3',
                'max:250',
                'regex:/^[а-яёА-ЯЁ0-9\s\"«»\-]+$/u',
            ],
            'img_product' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,svg,webp',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[а-яёА-ЯЁ0-9\s\r\n\.,\-\(\)\!\?\%\:]+$/u',
            ],
            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:100000',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ],
        [
            'required' => 'Данное поле должно быть заполнено',
            'name_product.max' => 'Максимальное количество символов для имени — 250',
            'name_product.min' => 'Минимальное количество символов для имени — 3',
            'name_product.regex' => 'Поле не соответствует шаблону: кириллица, цифры, пробелы и кавычки',
            'img_product.image' => 'Файл должен быть изображением',
            'img_product.mimes' => 'Допустимые форматы: jpeg, png, jpg, gif, svg, webp',
            'img_product.max' => 'Размер картинки не должен превышать 2 МБ',
            'description.max' => 'Максимальное количество символов для описания — 255',
            'description.min' => 'Минимальное количество символов для описания — 5',
            'description.regex' => 'Поле не соответствует шаблону: кириллица, цифры и знаки препинания',
            'price.numeric' => 'Цена должна быть числом',
            'price.min' => 'Цена должна быть больше 0',
            'price.max' => 'Цена не должна превышать 100 000',
            'category_id.exists' => 'Выбрана несуществующая категория',
        ]);

        $imagePath = $request->file('img_product')->store('public/images');
        Product::create([
            'name_product' => $request->name_product,
            'img_product' => Storage::url($imagePath),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'delet' => 0,
        ]);

        return redirect()->route('admin.products')->with('success', 'Продукт успешно добавлен!');
    }

    public function edit_product($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('delet', 0)->get();

        return view('admin.form_edit_product', compact('product', 'categories'));
    }

    public function update_product(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'name_product' => [
                'required',
                'string',
                'min:3',
                'max:250',
                'regex:/^[а-яёА-ЯЁ0-9\s\"«»\-]+$/u'
            ],
            'img_product' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,svg,webp',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[а-яёА-ЯЁ0-9\s\r\n\.,\-\(\)\!\?\%\:]+$/u',
            ],
            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:100000',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ],
        [
            'required' => 'Данное поле должно быть заполнено',
            'name_product.max' => 'Максимальное количество символов для имени — 250',
            'name_product.min' => 'Минимальное количество символов для имени — 3',
            'name_product.regex' => 'Поле не соответствует шаблону: кириллица, цифры, пробелы и кавычки',
            'img_product.image' => 'Файл должен быть изображением',
            'img_product.mimes' => 'Допустимые форматы: jpeg, png, jpg, gif, svg, webp',
            'img_product.max' => 'Размер картинки не должен превышать 2 МБ',
            'description.max' => 'Максимальное количество символов для описания — 255',
            'description.min' => 'Минимальное количество символов для описания — 5',
            'description.regex' => 'Поле не соответствует шаблону: кириллица, цифры и знаки препинания',
            'price.numeric' => 'Цена должна быть числом',
            'price.min' => 'Цена должна быть больше 0',
            'price.max' => 'Цена не должна превышать 100 000',
            'category_id.exists' => 'Выбрана несуществующая категория',
        ]);

        $data = [
            'name_product' => $request->name_product,
            'description'  => $request->description,
            'price'        => $request->price,
            'category_id'  => $request->category_id,
        ];

        if ($request->hasFile('img_product')) {
            if ($product->img_product) {
                $oldPath = str_replace('/storage/', 'public/', $product->img_product);
                Storage::delete($oldPath);
            }

            $imagePath = $request->file('img_product')->store('public/images');
            $data['img_product'] = Storage::url($imagePath);
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Продукт успешно обновлен!');
    }

    public function delete_product($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['delet' => 1]);

        return redirect()->route('admin.products')->with('success', 'Продукт перемещен в удаленные!');
    }
    public function restore_product($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['delet' => 0]);

        return redirect()->route('admin.products')->with('success', 'Продукт успешно восстановлен!');
    }

    public function statistic(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $orders = Order::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->get();

        $demand = [];

        foreach ($orders as $order) {
            if (is_array($order->items)) {
                foreach ($order->items as $item) {
                    $name = $item['name_product'] ?? 'Неизвестный товар';
                    $amount = (int) ($item['amount'] ?? 1);

                    if (!isset($demand[$name])) {
                        $demand[$name] = 0;
                    }
                    $demand[$name] += $amount;
                }
            }
        }
        arsort($demand);
        $labels = array_keys($demand);
        $data = array_values($demand);
        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_price');

        return view('admin.statistic', compact(
            'labels',
            'data',
            'month',
            'year',
            'totalOrders',
            'totalRevenue'
        ));
    }
    public function report(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $orders = Order::where('status_order_id', 4)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderByDesc('created_at')
            ->get();

        $addonsMap = \App\Models\Addon::pluck('name_addon', 'id');
        $totalRevenue = $orders->sum('total_price');

        return view('admin.report', compact('orders', 'month', 'year', 'totalRevenue', 'addonsMap'));
    }

    public function downloadReportPdf(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $orders = Order::where('status_order_id', 4)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('created_at')
            ->get();

        $addonsMap = \App\Models\Addon::pluck('name_addon', 'id');
        $totalRevenue = $orders->sum('total_price');

        $months = [
            1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
            5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
            9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
        ];
        $monthName = $months[(int)$month] ?? $month;

        return view('admin.report_pdf', compact('orders', 'monthName', 'year', 'totalRevenue', 'addonsMap'));
    }

}
