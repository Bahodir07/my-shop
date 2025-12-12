<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Редактор Товаров') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1><strong>Редактировать: {{ $product->name }}</strong></h1>
                    <form action="/product/{{ $product->id }}" enctype="multipart/form-data" method="POST">

                        @csrf
                        @method('PUT')
                        <div>
                            <label><strong>Название:</strong></label><br>
                            <input type="text" style="border-radius: 5px " name="name" value="{{ $product->name }}">
                        </div>
                        <br>
                        <div>
                            <label><strong>Описание:</strong></label><br>
                            <textarea name="description"
                                      style="border-radius: 5px ">{{ $product->description }}</textarea>
                        </div>
                        <br>
                        <div class="mt-4">
                            <label>Фото товара:</label><br>
                            <input type="file" name="image" class="border p-2 w-full" style="border-radius: 5px; width: 25%">
                        </div>
                        <br>
                        <div>
                            <label><strong>Цена:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="price" value="{{ $product->price }}"
                                   step="0.01">
                        </div>
                        <br>
                        <div>
                            <label><strong>Скидка:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="discount"
                                   value="{{ $product->discount }}" step="any|0.01">
                        </div>
                        <br>
                        <div class="mt-4">
                            <label>Категория:</label><br>
                            <select name="category_id" style="border: 1px solid #ccc; border-radius: 5px; padding: 5px; width: 12%;">
                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ $product->category_id == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <br>
                        <br>
                        <button
                            style="background: blue; color: white; padding: 10px; text-decoration: none; border-radius: 5px;"
                            type="submit">Обновить
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
