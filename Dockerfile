FROM php:8.2-apache

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set document root to project root (the .htaccess handles routing)
ENV APACHE_DOCUMENT_ROOT=/var/www/html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Allow .htaccess overrides
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Install PHP extensions for MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Create session storage directory
RUN mkdir -p /var/www/html/storage/sessions && chmod -R 777 /var/www/html/storage

# Copy project files
COPY . /var/www/html/

# Set proper permissions for storage
RUN chmod -R 777 /var/www/html/storage

# Expose port 80
EXPOSE 80
