FROM php:8.3-apache
WORKDIR /var/www/html
COPY index.php application.php privacy.php terms.php submit-enquiry.php ./
COPY includes/ includes/
COPY assets/ assets/
EXPOSE 80
