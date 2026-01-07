<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Каталог товаров') }}
        </h2>

        <div class="mb-4">
            <form action="{{ route('catalog') }}" method="GET" class="flex gap-2">

                <input
                    type="text"
                    name="search"
                    placeholder="Поиск товаров..."
                    value="{{ request('search') }}"
                    class="border border-gray-300 rounded-md p-2 w-full"
                >

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                    Найти
                </button>

                <a href="{{ route('catalog') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 flex items-center">
                    Сброс
                </a>
            </form>
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div style="margin-bottom: 20px;">
                        @auth
                            @if(Auth::user()->is_admin)
                                <a href="/product/create"
                                   style="background: blue; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
                                    + Добавить новый товар
                                </a>
                            @endif
                        @endauth
                    </div>

                    @foreach ($products as $product)
                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 10px; padding-bottom: 10px;">
                            <h3 style="font-size: 1.2rem; font-weight: bold;">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500">
                                Категория: {{ $product->category->name }}
                            </p>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     style="max-width: 200px; margin-bottom: 10px; border-radius: 5px;">
                            @else
                                <div
                                    style="width: 200px; height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                    Нет фото
                                </div>
                            @endif
                            <p>{{ $product->description }}</p>
                            <p><strong>Цена: {{ $product->price }} $</strong></p>
                            <p style="color: #f61500"><strong>Скидка: {{ $product->discount }} %</strong></p>

                            <div style="display: flex; gap: 10px;">
                                @auth
                                    @if(Auth::user()->is_admin)
                                        <a href="/product/{{ $product->id }}/edit"
                                           style="color: blue;">Редактировать</a>

                                        <form action="/product/{{ $product->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: red;">Удалить</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
