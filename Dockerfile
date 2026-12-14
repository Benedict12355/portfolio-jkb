
FROM php:8.5-apache

# Install required PHP extensions
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libonig-dev \
    unzip \
    && docker-php-ext-install intl mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Install production dependencies
RUN composer install --no-dev --optimize-autoloader

# Set CI4 public folder as Apache document root
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

# Configure public directory
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/ci4.conf \
    && a2enconf ci4

# Set writable permissions
RUN chown -R www-data:www-data writable \
    && chmod -R 775 writable

# Railway port configuration

CMD ["sh", "-c", "PORT=${PORT:-8080}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
