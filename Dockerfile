FROM php:8.2-apache

# Copy application files into Apache web root
COPY . /var/www/html/

# Ensure data directory exists and is writable for optional JSON logging
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data

# Allow cloud hosts (like Render) to inject PORT dynamically
ENV APACHE_DOCUMENT_ROOT=/var/www/html
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

ENV PORT=8080
EXPOSE 8080

CMD ["apache2-foreground"]
