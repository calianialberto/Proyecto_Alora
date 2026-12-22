# Utilizamos Ubuntu 24.04 como imagen base
FROM ubuntu:24.04

# Establecemos el timezone y evitamos preguntas interactivas durante el build
ENV TZ=Europe/Madrid
ENV DEBIAN_FRONTEND=noninteractive

# 1. Instalamos add-apt-repository y añadimos el PPA de Ondřej Surý
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        software-properties-common \
        gnupg2 \
        ca-certificates && \
    add-apt-repository -y ppa:ondrej/php && \
    apt-get update

# 2. Instalamos Apache, PHP 8.5 (sin fijar subversión) y extensiones para Laravel
RUN apt-get install -y --no-install-recommends \
        apache2 \
        php8.5 \
        libapache2-mod-php8.5 \
        php8.5-cli \
        php8.5-common \
        php8.5-mysql \
        php8.5-pgsql \
        php8.5-sqlite3 \
        php8.5-gd \
        php8.5-zip \
        php8.5-bcmath \
        php8.5-mbstring \
        php8.5-xml \
        php8.5-curl \
        php8.5-intl \
        unzip \
        zip \
        git \
        curl \
    && rm -rf /var/lib/apt/lists/*

# 3. Desactivamos autoindex y habilitamos rewrite y ssl
RUN a2dismod -f autoindex && \
    a2enmod rewrite && \
    a2enmod ssl

# 4. Creamos directorios necesarios con permisos para el usuario de Apache
RUN mkdir -p /var/run/apache2 /var/lock/apache2 /var/log/apache2 && \
    chown -R www-data:www-data /var/run/apache2 /var/lock/apache2 /var/log/apache2

# 5. Establecemos el directorio de trabajo en el directorio web raíz
WORKDIR /var/www/html/

# 6. Copiamos la aplicación Laravel
COPY ./app /var/www/html/

# 7. Instalamos Composer y las dependencias de Laravel
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# 8. Establecemos permisos para Laravel
RUN chown -R www-data:www-data \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/database && \
    chmod -R 775 \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/database

# 9. Establecemos la raíz web de Apache en el directorio public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 10. Copiamos el VirtualHost con SSL, activamos nuestro sitio y desactivamos el de por defecto
COPY ./config/alora-ssl.conf /etc/apache2/sites-available/alora-ssl.conf
RUN a2dissite 000-default && a2ensite alora-ssl

# Cambiamos de root al usuario www-data
USER www-data

# Ponemos en escucha los puertos 80 (redirección) y 443 (HTTPS)
EXPOSE 80 443

# Levantamos el demonio de Apache
CMD ["apachectl", "-D", "FOREGROUND"]