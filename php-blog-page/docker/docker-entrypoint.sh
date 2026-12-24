#!/bin/bash

# Copy Apache config
cp /var/www/html/config/apache-config.conf /etc/apache2/sites-available/000-default.conf

# Set proper permissions
chmod 755 /var/www/html
chmod 755 /var/www/html/public
chown -R www-data:www-data /var/www/html/storage
chmod -R 755 /var/www/html/storage

# Start Apache
exec apache2-foreground
