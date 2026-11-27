FROM php:8.2-apache

# Instalar extensiones necesarias (pdo, pdo_mysql)
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Configurar Apache para usar la variable de entorno PORT que Render asigna
ENV PORT 80
EXPOSE 80

# Reemplazar el puerto de escucha en Apache para usar $PORT de Render
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Permitir .htaccess Override
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copiar el código del proyecto al directorio web de Apache
COPY . /var/www/html/

# Ajustar permisos para subidas de archivos en assets/uploads
RUN chown -R www-data:www-data /var/www/html/assets && chmod -R 775 /var/www/html/assets

CMD ["apache2-foreground"]
