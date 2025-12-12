<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Добавит Товар') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div style="color: red; border: 1px solid red; border-radius: 5px; padding: 10px; margin-bottom: 10px; width: 25%">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="/product" enctype="multipart/form-data" method="POST">

                        @csrf

                        <div>
                            <label><strong>Название:</strong></label><br>
                            <input type="text" style="border-radius: 5px " name="name" placeholder="Например, Ноутбук">
                        </div>
                        <br>
                        <div>
                            <label><strong>Описание:</strong></label><br>
                            <textarea name="description" style="border-radius: 5px "
                                      placeholder="Описание товара"></textarea>
                        </div>
                        <br>
                        <div class="mt-4">
                            <label><strong>Фото товара:</strong></label><br>
                            <input type="file" name="image" class="border p-2 w-full" style="border-radius: 5px; width: 25%">
                        </div>
                        <br>
                        <div>
                            <label><strong>Цена:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="price" placeholder="1000"
                                   step="0.01">
                        </div>
                        <br>
                        <br>
                        <div>
                            <label><strong>Скидка:</strong></label><br>
                            <input type="number" style="border-radius: 5px " name="discount" placeholder="5%">
                        </div>
                        <br>
                        <div class="mt-4">
                            <label><strong>Категория:</strong></label><br>
                            <select name="category_id"
                                    style="border: 1px solid #ccc; border-radius: 5px; padding: 5px; width: 12%">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <br>
                        <button
                            style="background: blue; color: white; padding: 10px; text-decoration: none; border-radius: 5px;"
                            type="submit">Сохранить товар
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
