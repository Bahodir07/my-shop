<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Каталог товаров') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div style="margin-bottom: 20px;">
                        <a href="/product/create"
                           style="background: blue; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
                            + Добавить новый товар
                        </a>
                    </div>

                    @foreach ($products as $product)
                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 10px; padding-bottom: 10px;">
                            <h3 style="font-size: 1.2rem; font-weight: bold;">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500">
                                Категория: {{ $product->category->name }}
                            </p>
                            <p>{{ $product->description }}</p>
                            <p><strong>Цена: {{ $product->price }} $</strong></p>
                            <p style="color: #f61500"><strong>Скидка: {{ $product->discount }} %</strong></p>

                            <div style="display: flex; gap: 10px;">
                                <a href="/product/{{ $product->id }}/edit" style="color: blue;">Редактировать</a>

                                <form action="/product/{{ $product->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: red;">Удалить</button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
