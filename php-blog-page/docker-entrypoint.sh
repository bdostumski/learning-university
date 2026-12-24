#!/bin/bash
set -e

# Fix permissions for directories that need to be writable by www-data
mkdir -p /var/www/html/logs
mkdir -p /var/www/html/tmp
mkdir -p /var/www/html/admin
mkdir -p /var/www/html/public
mkdir -p /var/www/html/images

# Ensure www-data can read the public directory
chown -R www-data:www-data /var/www/html/public
chown -R www-data:www-data /var/www/html/logs
chown -R www-data:www-data /var/www/html/tmp
chown -R www-data:www-data /var/www/html/admin/includes
chown -R www-data:www-data /var/www/html/images

# Set proper permissions
chmod -R 755 /var/www/html/public
chmod -R 775 /var/www/html/logs
chmod -R 775 /var/www/html/tmp
chmod -R 755 /var/www/html/admin
chmod -R 755 /var/www/html/images

# Wait for PostgreSQL to be ready
echo "Waiting for PostgreSQL..."
for i in {1..30}; do
  if PGPASSWORD=postgres psql -h postgres -U postgres -d blog_db -c "SELECT 1" >/dev/null 2>&1; then
    echo "PostgreSQL is ready!"
    break
  fi
  echo "Attempt $i/30: PostgreSQL not ready yet..."
  sleep 1
done

# Load database schema if tables don't exist
echo "Checking if database schema exists..."
if ! PGPASSWORD=postgres psql -h postgres -U postgres -d blog_db -c "SELECT 1 FROM articles LIMIT 1" >/dev/null 2>&1; then
  echo "Loading database schema..."
  if [ -f /var/www/html/blog_db.sql ]; then
    PGPASSWORD=postgres psql -h postgres -U postgres -d blog_db < /var/www/html/blog_db.sql
    echo "Database schema loaded successfully!"
  else
    echo "Warning: blog_db.sql not found"
  fi
else
  echo "Database schema already exists"
fi

# Start Apache
exec apache2-foreground
