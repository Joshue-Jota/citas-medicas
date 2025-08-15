FROM php:8.2-apache

# instalar extensiones PHP necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Copiar todo el proyecto al contenedor
COPY . /var/www/html/

# Si vas a usar un script start.sh
RUN chmod +x /var/www/html/start.sh

WORKDIR /var/www/html/public

EXPOSE 80

# Usa el entrypoint estándar de PHP-Apache
CMD ["apache2-foreground"]
