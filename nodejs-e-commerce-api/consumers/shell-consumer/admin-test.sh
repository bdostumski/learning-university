#!/bin/bash

# Admin CRUD Test
. ./api-commons.sh

echo ""
echo "╔════════════════════════════════════════╗"
echo "║   ADMIN CRUD TEST                      ║"
echo "║   Full Admin Operations                ║"
echo "╚════════════════════════════════════════╝"

# 1. REGISTER ADMIN
echo ""
echo "1. Register Admin User"
echo "======================"

response=$(curl -s -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/register" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"name": "Admin User", "email": "admin@test.com", "password": "Admin123456"}')

code=${response: -3}
body=${response%???}

if [ "$code" = "201" ]; then
    echo "✓ Admin registered"
else
    echo "✗ Failed (HTTP $code): $body"
    exit 1
fi

sleep 1

# 2. MAKE ADMIN
echo ""
echo "2. Make Admin Role"
echo "=================="
# Note: First user is auto-admin, but let's verify
cd ../../ && node << 'MONGONODE'
const mongoose = require('mongoose');
require('dotenv').config();

(async () => {
  try {
    await mongoose.connect(process.env.MONGO_URI);
    const User = require('./models/User');
    await User.updateOne({ email: 'admin@test.com' }, { role: 'admin' });
    console.log('✓ Admin role set');
    process.exit(0);
  } catch (err) {
    console.error('Error:', err.message);
    process.exit(1);
  }
})();
MONGONODE
cd consumers/shell-consumer

sleep 1

# 3. LOGIN
echo ""
echo "3. Login as Admin"
echo "================="

response=$(curl -s -b "$COOKIE_JAR" -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/login" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"email": "admin@test.com", "password": "Admin123456"}')

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    role=$(echo $body | jq -r '.user.role')
    echo "✓ Login successful - Role: $role"
else
    echo "✗ Login failed (HTTP $code)"
    exit 1
fi

sleep 1

# 4. CREATE PRODUCT 1
echo ""
echo "4. Create Product 1"
echo "==================="

response=$(curl -s -b "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/products" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"name": "Laptop", "price": 999.99, "description": "High-end laptop", "category": "office", "company": "ikea", "inventory": 5}')

code=${response: -3}
body=${response%???}

if [ "$code" = "201" ]; then
    product_id=$(echo $body | jq -r '.product._id')
    echo "✓ Product created: $product_id"
else
    echo "✗ Failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
fi

sleep 1

# 5. CREATE PRODUCT 2
echo ""
echo "5. Create Product 2"
echo "==================="

response=$(curl -s -b "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/products" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"name": "Monitor", "price": 299.99, "description": "4K Monitor", "category": "office", "company": "ikea", "inventory": 10}')

code=${response: -3}
body=${response%???}

if [ "$code" = "201" ]; then
    product_id2=$(echo $body | jq -r '.product._id')
    echo "✓ Product created: $product_id2"
else
    echo "✗ Failed (HTTP $code)"
fi

sleep 1

# 6. GET ALL PRODUCTS
echo ""
echo "6. Get All Products"
echo "==================="

response=$(curl -s -X GET "$API_BASE_URL/$API_VERSION/products" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    count=$(echo $body | jq '.count')
    echo "✓ Retrieved $count products"
else
    echo "✗ Failed (HTTP $code)"
fi

sleep 1

# 7. UPDATE PRODUCT
echo ""
echo "7. Update Product 1"
echo "==================="

response=$(curl -s -b "$COOKIE_JAR" -X PATCH "$API_BASE_URL/$API_VERSION/products/$product_id" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"price": 899.99, "inventory": 3}')

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    new_price=$(echo $body | jq -r '.product.price')
    echo "✓ Product updated - New price: \$$new_price"
else
    echo "✗ Failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
fi

sleep 1

# 8. DELETE PRODUCT
echo ""
echo "8. Delete Product 2"
echo "==================="

response=$(curl -s -b "$COOKIE_JAR" -X DELETE "$API_BASE_URL/$API_VERSION/products/$product_id2" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ Product deleted"
else
    echo "✗ Failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
fi

sleep 1

# 9. GET ALL ORDERS (Admin)
echo ""
echo "9. Get All Orders (Admin Only)"
echo "=============================="

response=$(curl -s -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/orders" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    count=$(echo $body | jq '.count' 2>/dev/null || echo "unknown")
    echo "✓ Orders retrieved - Count: $count"
else
    echo "✗ Failed (HTTP $code)"
fi

# 10. LOGOUT
echo ""
echo "10. Logout"
echo "=========="

response=$(curl -s -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/auth/logout" \
    -w "%{http_code}")

code=${response: -3}

if [ "$code" = "200" ]; then
    echo "✓ Logged out"
else
    echo "✗ Logout failed (HTTP $code)"
fi

rm -f "$COOKIE_JAR"

echo ""
echo "╔════════════════════════════════════════╗"
echo "║   Admin CRUD Test Complete!            ║"
echo "╚════════════════════════════════════════╝"
echo ""
