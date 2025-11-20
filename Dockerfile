FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip unzip \
    && docker-php-ext-install mysqli pdo pdo_mysql gd

# Habilitar mod_rewrite El archivo .htaccess requiere mod_rewrite para que Apache envíe todas las peticiones a index.php.
RUN a2enmod rewrite

# Configurar DOCUMENT ROOT a public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# Copiar el proyecto
COPY . /var/www/html/

# Instalar composer dentro del contenedor
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html/

RUN composer install || true

RUN chown -R www-data:www-data /var/www/html
