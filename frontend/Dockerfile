# PHP 8.2 + Apache, matching the Freight frontend image so both projects run
# the same runtime. The curl extension (used by src/helpers/api_helper.php) is
# compiled into the official image already.
FROM php:8.2-apache

# Keep the Apache server name explicit; without this every request logs
# "Could not reliably determine the server's fully qualified domain name".
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY . /var/www/html/

EXPOSE 80
