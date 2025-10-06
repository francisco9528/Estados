# Imagen base
FROM nginx:1.27.3

LABEL description = "web sever nginx php 8.2"
LABEL vendor = "Francisco Flores"

# Instalación de paquetes y dependencias
RUN apt-get update && \
    apt-get install -y \
    curl \
    unzip \
    php8.2 \
    php8.2-fpm \
    php8.2-cli \
    php8.2-opcache \
    php8.2-common \
    php8.2-mysql \
    php8.2-zip \
    php8.2-xml \
    php8.2-mbstring \
    php8.2-curl

# Instalacon de composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Puerto en el que el container escucha
EXPOSE 80

# inicia servicios
CMD service php8.2-fpm start && chown -R www-data:nginx /var/run/php && nginx -g "daemon off;"
