<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.required' => 'Выберите файл с картинкой',
            'image.image' => 'Файл должен быть картинкой',
            'image.mimes' => 'Допустимые форматы: jpg, png, webp',
            'image.max' => 'Размер картинки не должен превышать 2 МБ',
        ]);

        $file = $request->file('image');
        $name = Str::uuid() . '.' . $file->extension();

        $file->move(public_path('uploads/products'), $name);

        return response()->json(['url' => '/uploads/products/' . $name], 201);
    }
}
