# 1. Берем за основу PHP 8.2
FROM php:8.2-cli

# 2. Устанавливаем системные утилиты и библиотеки для базы данных (Postgres)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    curl \
    gnupg

# 3. Устанавливаем Node.js (нужен для стилей Tailwind)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# 4. Устанавливаем расширения PHP для работы с базой данных
RUN docker-php-ext-install pdo pdo_pgsql

# 5. Устанавливаем Composer (менеджер пакетов)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 6. Копируем файлы проекта внутрь контейнера
WORKDIR /var/www/html
COPY . .

# 7. Устанавливаем зависимости Laravel
RUN composer install --no-dev --optimize-autoloader

# 8. Собираем красивые стили (Front-end)
RUN npm install && npm run build

# 9. Говорим, какой порт будет слушать сервер
EXPOSE 8080

# 10. Команда запуска: Накатить миграции и запустить сервер
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8080
