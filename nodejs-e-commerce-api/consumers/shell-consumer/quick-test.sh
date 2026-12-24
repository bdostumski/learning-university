#!/bin/bash

# Source common functions
. ./api-commons.sh

echo "================================"
echo "Quick Interactive CRUD Test"
echo "================================"

echo ""
echo "1. REGISTER NEW USER"
echo "===================="

# Register
response=$(curl -s -m 10 -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/register" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"name": "John Doe", "email": "john@test.com", "password": "John123456"}')

code=${response: -3}
body=${response%???}

if [ "$code" = "201" ]; then
    echo "✓ User registered (HTTP 201)"
else
    echo "✗ Registration failed (HTTP $code)"
    echo "Response: $body"
fi

echo ""
echo "2. LOGIN"
echo "========"

response=$(curl -s -m 10 -b "$COOKIE_JAR" -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/login" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"email": "john@test.com", "password": "John123456"}')

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ User logged in (HTTP 200)"
    echo "Response: $(echo $body | jq -r '.user')"
else
    echo "✗ Login failed (HTTP $code)"
    echo "Response: $body"
fi

sleep 1

echo ""
echo "3. GET CURRENT USER PROFILE"
echo "==========================="

response=$(curl -s -m 10 -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/users/showMe" \
    -H "Content-Type: application/json" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ Profile retrieved (HTTP 200)"
    echo "User: $(echo $body | jq -r '.user.name')"
else
    echo "✗ Get profile failed (HTTP $code)"
    echo "Response: $body"
fi

sleep 1

echo ""
echo "4. GET ALL USERS"
echo "================"

response=$(curl -s -m 10 -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/users" \
    -H "Content-Type: application/json" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    count=$(echo $body | jq '.users | length')
    echo "✓ Users list retrieved (HTTP 200) - Total: $count users"
else
    echo "✗ Get users failed (HTTP $code)"
fi

sleep 1

echo ""
echo "5. GET ALL PRODUCTS"
echo "==================="

response=$(curl -s -m 10 -X GET "$API_BASE_URL/$API_VERSION/products" \
    -H "Content-Type: application/json" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    count=$(echo $body | jq '.count')
    echo "✓ Products retrieved (HTTP 200) - Total: $count products"
else
    echo "✗ Get products failed (HTTP $code)"
fi

sleep 1

echo ""
echo "6. UPDATE USER PROFILE"
echo "======================"

response=$(curl -s -m 10 -b "$COOKIE_JAR" -X PATCH "$API_BASE_URL/$API_VERSION/users/updateUser" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d '{"name": "John Doe Updated", "email": "john@test.com"}')

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ Profile updated (HTTP 200)"
    echo "New name: $(echo $body | jq -r '.user.name')"
else
    echo "✗ Update profile failed (HTTP $code)"
    echo "Response: $body"
fi

sleep 1

echo ""
echo "7. LOGOUT"
echo "========="

response=$(curl -s -m 10 -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/auth/logout" \
    -H "Content-Type: application/json" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ User logged out (HTTP 200)"
else
    echo "✗ Logout failed (HTTP $code)"
fi

echo ""
echo "================================"
echo "Test Complete!"
echo "================================"

rm -f "$COOKIE_JAR"
