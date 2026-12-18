@props(['product'])

<div class="gallery-card">
    <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
    <h3>{{ $product->name }}</h3>
    <p class="gallery-category">{{ $product->category->name }}</p>
    <p class="gallery-price">{{ $product->price }}</p>
</div>
