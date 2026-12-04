@extends('layouts.forms_admin')

@section('title', 'Редактирование продукта')
@section('content')
    <h2>Редактирование продукта</h2>
    <form method="post" action="{{ route('admin.product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="input-group">
            <label class="input-label">Название продукта</label>
            <input type="text" name="name_product" class="input-field" value="{{ old('name_product', $product->name_product) }}">
            @error('name_product')<span class="error-message">{{ $message }}</span>@enderror

            @if($product->img_product)
                <label class="input-label">Текущая картинка</label>
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset($product->img_product) }}" alt="{{ $product->name_product }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;">
                </div>
            @endif

            <label class="input-label">Новая картинка (оставьте пустым, чтобы не менять)</label>
            <input type="file" name="img_product" class="input-field" accept="image/*">
            @error('img_product')<span class="error-message">{{ $message }}</span>@enderror

            <label class="input-label">Цена продукта</label>
            <input type="number" name="price" class="input-field" value="{{ old('price', $product->price) }}" step="0.01">
            @error('price')<span class="error-message">{{ $message }}</span>@enderror

            <label class="input-label">Описание продукта</label>
            <input type="textarea" name="description" class="input-field" value="{{ old('description', $product->description) }}">
            @error('description')<span class="error-message">{{ $message }}</span>@enderror

            <label class="input-label">Выберите категорию</label>
            <select name="category_id" class="input-field">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')<span class="error-message">{{ $message }}</span>@enderror

            <button class="btn-form add-btn" type="submit">Сохранить изменения</button>
        </div>
    </form>
@endsection
