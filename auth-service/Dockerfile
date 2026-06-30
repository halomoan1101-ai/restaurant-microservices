FROM php:8.2-cli

RUN apt-get update && apt-get install -y default-mysql-client libpng-dev libzip-dev zip unzip git && \
    docker-php-ext-install pdo pdo_mysql && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY . .

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000