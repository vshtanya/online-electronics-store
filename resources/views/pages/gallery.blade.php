@extends('layouts.app')

@section('title', 'Галерея товаров')

@section('content')
    <h1>Галерея товаров</h1>

    <div class="gallery-filters">
        <a href="/pages/gallery" class="chip {{ request('category') ? '' : 'active' }}">Все</a>
        @foreach ($categories as $category)
            <a href="/pages/gallery?category={{ $category->slug }}"
               class="chip {{ request('category') === $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <p class="gallery-count">
        Найдено: {{ $products->total() }}.
        Страница {{ $products->currentPage() }} из {{ $products->lastPage() }}
    </p>

    @if ($products->count())
        <div class="gallery-grid">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @else
        <p>В этой категории пока нет товаров.</p>
    @endif

    {{ $products->links('pagination.custom') }}
@endsection