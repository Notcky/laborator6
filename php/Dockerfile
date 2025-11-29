FROM php:7.4-fpm
RUN apt-get update &&     apt-get install -y libzip-dev libpq-dev default-mysql-client &&     docker-php-ext-install mysqli pdo pdo_mysql &&     rm -rf /var/lib/apt/lists/*
