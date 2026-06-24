FROM php:7.4-fpm

# Instalar dependências básicas se necessário (por exemplo, zip, opcache)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
  && docker-php-ext-install zip opcache

# Configuração de diretório de trabalho
WORKDIR /var/www/html
