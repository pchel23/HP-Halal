@extends('layouts.forms_admin')
@section('title', 'Создание продукта')
@section('content')
    <h2>Создание продукта</h2>

    <form method="post" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="input-group">
            <label class="input-label">Название продукта</label>
            <input type="text" name="name_product" class="input-field" value="{{ old('name_product') }}">
            @error('name_product')
                <span class="error-message">{{ $message }}</span>
            @enderror

        <label class="input-label">Картинка продукта</label>
<input type="file" name="img_product" class="input-field" accept="image/*">
@error('img_product')
    <span class="error-message">{{ $message }}</span>
@enderror


            <label class="input-label">Описание</label>
            <textarea name="description" class="input-field">{{ old('description') }}</textarea>
            @error('description')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label class="input-label">Цена</label>
            <input type="number" name="price" class="input-field" value="{{ old('price') }}" step="0.01">
            @error('price')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label class="input-label">Выберите категорию</label>
            <select name="category_id" class="input-field">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <button class="btn-form add-btn" type="submit">Добавить продукт</button>
        </div>
    </form>
@endsection
