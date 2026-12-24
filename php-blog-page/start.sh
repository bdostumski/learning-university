#!/bin/bash

echo "================================"
echo "Starting PHP Simple Blog..."
echo "================================"

# Delete security temp file
if [[ -d ./tmp ]]; then
	sudo rm -rf ./tmp/*
fi

# Check if Docker is running
if ! docker info >/dev/null 2>&1; then
	echo "❌ Error: Docker daemon is not running"
	exit 1
fi

# Check if docker-compose is available
if ! command -v docker-compose &>/dev/null; then
	echo "❌ Error: docker-compose is not installed"
	exit 1
fi

# Start containers
echo ""
echo "🐳 Starting Docker containers..."
docker-compose up -d --build

# Wait for services to be ready
echo ""
echo "⏳ Waiting for services to start..."
sleep 10

# Check if web service is running
if docker ps | grep -q "php-web"; then
	echo "✓ Web server is running"
else
	echo "❌ Web server failed to start"
	docker logs php-web
	exit 1
fi

# Check if database is ready
if docker ps | grep -q "postgres"; then
	echo "✓ Database is running"
else
	echo "❌ Database failed to start"
	exit 1
fi

# Wait a bit more for initialization
sleep 5

# Display service URLs
echo ""
echo "================================"
echo "✅ Blog Application Started!"
echo "================================"
echo ""
echo "🌐 Services:"
echo "   Homepage:   http://localhost:8080"
echo "   Articles:   http://localhost:8080/article.php?id=1"
echo "   Admin:      http://localhost:8080/admin/index.php"
echo "   API:        http://localhost:8080/api/articles"
echo "   PGAdmin:    http://localhost:5050"
echo ""
echo "🔐 Admin Credentials:"
echo "   Username: admin"
echo "   Password: admin123"
echo ""
echo "📊 Database Credentials:"
echo "   Host:     localhost"
echo "   Port:     5432"
echo "   User:     postgres"
echo "   Password: postgres"
echo "   Database: blog_db"
echo ""
echo "🛑 To stop: docker-compose down"
echo "================================"
