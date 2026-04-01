# Use an official PHP image with Apache
FROM php:8.2-apache

# Install PDO MySQL and PostgreSQL drivers
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql

# Enable Apache mod_rewrite for REST routing
RUN a2enmod rewrite

# Copy your project files to the server
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Expose port 80
EXPOSE 80
