<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryPageTest extends TestCase
{
    use RefreshDatabase;

    private function makeProducts(int $count): void
    {
        $category = Category::forceCreate(['name' => 'Смартфоны', 'slug' => 'smartphones']);

        for ($i = 1; $i <= $count; $i++) {
            Product::create([
                'category_id' => $category->id,
                'name' => 'Phone ' . $i,
                'specs' => 'test',
                'price' => '100 BYN',
                'stock' => 5,
                'sold' => 0,
                'image' => '/test.jpg',
            ]);
        }
    }

    public function test_gallery_page_shows_products(): void
    {
        $this->makeProducts(3);

        $this->get('/pages/gallery')
            ->assertOk()
            ->assertSee('Phone 1')
            ->assertSee('Phone 3');
    }

    public function test_gallery_is_paginated_by_twelve(): void
    {
        $this->makeProducts(13);

        $this->get('/pages/gallery')
            ->assertOk()
            ->assertSee('Phone 12')
            ->assertDontSee('Phone 13');

        $this->get('/pages/gallery?page=2')
            ->assertOk()
            ->assertSee('Phone 13')
            ->assertDontSee('Phone 12');
    }

    public function test_gallery_filters_by_category(): void
    {
        $this->makeProducts(2);
        $other = Category::forceCreate(['name' => 'Наушники', 'slug' => 'headphones']);
        Product::create([
            'category_id' => $other->id,
            'name' => 'Buds Pro',
            'specs' => 'test',
            'price' => '50 BYN',
            'stock' => 5,
            'sold' => 0,
            'image' => '/test.jpg',
        ]);

        $this->get('/pages/gallery?category=headphones')
            ->assertOk()
            ->assertSee('Buds Pro')
            ->assertDontSee('Phone 1');
    }
}
