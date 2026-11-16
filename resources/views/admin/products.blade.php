@extends('layouts.app_admin')
@section('title', 'Продукты')
@section('content')
    <h1 class="main-title">ПРОДУКТЫ</h1>
    <div class="list-container">
        @forelse($products as $product)
            <div class="list-item">
                <div class="item-info">
                    @if($product->img_product)
                        <img src="{{ asset($product->img_product) }}" alt="{{ $product->name_product }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                    @endif
                    <strong>№ {{ $product->id }}:</strong>
                    <span>название: {{ $product->name_product }}</span>
                     <span>описание: {{ $product->description }}</span>
                   <span>категория: {{ $product->category_name }}</span>
                     <span>цена: {{ $product->price }}</span>
                </div>
                <div class="item-actions">
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn-edit">Редактировать</a>
                    <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" ...>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Удалить</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="list-item">
                <div class="item-info">
                    <span>Продукты еще не добавлены.</span>
                </div>
            </div>
        @endforelse
    </div>
    <a href="{{ route('form_product') }}" class="add-btn">+</a>
@endsection
