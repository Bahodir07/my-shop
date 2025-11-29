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
                    <form action="/product/{{ $product->id }}" method="POST">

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
                        <div>
                            <label><strong>Цена:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="price" value="{{ $product->price }}">
                        </div>
                        <div>
                            <label><strong>Скидка:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="discount"
                                   value="{{ $product->discount }}">
                        </div>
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
