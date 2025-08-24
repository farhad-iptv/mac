# Use PHP 8 with Apache
FROM php:8.2-apache

# Copy project files into the container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
