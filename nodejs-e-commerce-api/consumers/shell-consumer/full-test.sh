#!/bin/bash

# Full interactive test with CRUD operations
. ./api-commons.sh

echo ""
echo "╔════════════════════════════════════════╗"
echo "║   FULL CRUD OPERATIONS TEST            ║"
echo "║   User Registration → Full Test Flow   ║"
echo "╚════════════════════════════════════════╝"

# 1. REGISTER
echo ""
echo "STEP 1: Register User"
echo "====================="
read -p "Enter username: " username
read -p "Enter email: " email
read -sp "Enter password (8+ chars): " password
echo ""
read -sp "Confirm password: " password_confirm
echo ""

if [ "$password" != "$password_confirm" ]; then
    echo "✗ Passwords don't match!"
    exit 1
fi

response=$(curl -s -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/register" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d "{\"name\": \"$username\", \"email\": \"$email\", \"password\": \"$password\"}")

code=${response: -3}
body=${response%???}

if [ "$code" = "201" ]; then
    echo "✓ User registered successfully"
else
    echo "✗ Registration failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    exit 1
fi

sleep 1

# 2. LOGIN
echo ""
echo "STEP 2: Login"
echo "============="
response=$(curl -s -b "$COOKIE_JAR" -c "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/auth/login" \
    -H "Content-Type: application/json" \
    -w "%{http_code}" \
    -d "{\"email\": \"$email\", \"password\": \"$password\"}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ Login successful"
    role=$(echo $body | jq -r '.user.role')
    user_id=$(echo $body | jq -r '.user.userId')
    echo "  Role: $role"
    echo "  ID: $user_id"
else
    echo "✗ Login failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    exit 1
fi

sleep 1

# 3. GET PROFILE
echo ""
echo "STEP 3: Get Current User Profile"
echo "================================="
response=$(curl -s -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/users/showMe" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    echo "✓ Profile retrieved"
    name=$(echo $body | jq -r '.user.name')
    email_resp=$(echo $body | jq -r '.user.email')
    echo "  Name: $name"
    echo "  Email: $email_resp"
else
    echo "✗ Failed (HTTP $code)"
    echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
fi

sleep 1

# 4. UPDATE PROFILE
echo ""
echo "STEP 4: Update Profile"
echo "======================"
read -p "Enter new name (or press Enter to skip): " new_name
if [ -n "$new_name" ]; then
    response=$(curl -s -b "$COOKIE_JAR" -X PATCH "$API_BASE_URL/$API_VERSION/users/updateUser" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"name\": \"$new_name\", \"email\": \"$email\"}")
    
    code=${response: -3}
    body=${response%???}
    
    if [ "$code" = "200" ]; then
        echo "✓ Profile updated"
    else
        echo "✗ Update failed (HTTP $code)"
        echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    fi
else
    echo "→ Skipped"
fi

sleep 1

# 5. BROWSE PRODUCTS
echo ""
echo "STEP 5: Browse Products"
echo "======================="
response=$(curl -s -X GET "$API_BASE_URL/$API_VERSION/products?page=1&limit=5" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ]; then
    count=$(echo $body | jq '.count')
    echo "✓ Retrieved $count products"
    
    if [ "$count" -gt 0 ]; then
        echo ""
        echo "Available products:"
        echo $body | jq -r '.products[] | "  - \(.name) (\(.price)) [ID: \(.id)]"' | head -5
    fi
else
    echo "✗ Failed to get products (HTTP $code)"
fi

sleep 1

# 6. CREATE PRODUCT (if admin)
if [ "$role" = "admin" ]; then
    echo ""
    echo "STEP 6: Create Product (Admin)"
    echo "=============================="
    read -p "Product name: " prod_name
    read -p "Product price: " prod_price
    read -p "Description: " prod_desc
    
    response=$(curl -s -b "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/products" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"name\": \"$prod_name\", \"price\": $prod_price, \"description\": \"$prod_desc\", \"category\": \"office\", \"company\": \"ikea\", \"inventory\": 10}")
    
    code=${response: -3}
    body=${response%???}
    
    if [ "$code" = "201" ]; then
        echo "✓ Product created"
        product_id=$(echo $body | jq -r '.product._id')
        echo "  ID: $product_id"
    else
        echo "✗ Failed (HTTP $code)"
        echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    fi
else
    echo ""
    echo "STEP 6: Create Product"
    echo "===================== (Skipped - User role, requires admin)"
fi

sleep 1

# 7. CREATE ORDER
echo ""
echo "STEP 7: Create Order"
echo "===================="
response=$(curl -s -X GET "$API_BASE_URL/$API_VERSION/products?page=1&limit=1" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ] && [ "$(echo $body | jq '.count')" -gt 0 ]; then
    product_id=$(echo $body | jq -r '.products[0]._id')
    
    response=$(curl -s -b "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/orders" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"items\": [{\"product\": \"$product_id\", \"amount\": 2}], \"tax\": 10, \"shippingFee\": 5}")
    
    code=${response: -3}
    body=${response%???}
    
    if [ "$code" = "201" ]; then
        echo "✓ Order created"
        order_id=$(echo $body | jq -r '.order._id')
        total=$(echo $body | jq -r '.order.total')
        echo "  Order ID: $order_id"
        echo "  Total: \$$total"
    else
        echo "✗ Failed (HTTP $code)"
        echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    fi
else
    echo "✗ No products available to create order"
fi

sleep 1

# 8. CREATE REVIEW
echo ""
echo "STEP 8: Create Review"
echo "====================="
response=$(curl -s -X GET "$API_BASE_URL/$API_VERSION/products?page=1&limit=1" \
    -w "%{http_code}")

code=${response: -3}
body=${response%???}

if [ "$code" = "200" ] && [ "$(echo $body | jq '.count')" -gt 0 ]; then
    product_id=$(echo $body | jq -r '.products[0]._id')
    product_name=$(echo $body | jq -r '.products[0].name')
    
    read -p "Rate product '$product_name' (1-5): " rating
    read -p "Review title: " title
    read -p "Review comment: " comment
    
    # Trim whitespace from rating
    rating=$(echo "$rating" | xargs)
    
    # Validate rating is a number
    if ! [[ "$rating" =~ ^[1-5]$ ]]; then
        echo "✗ Invalid rating. Must be 1-5. Got: '$rating'"
    else
        response=$(curl -s -b "$COOKIE_JAR" -X POST "$API_BASE_URL/$API_VERSION/reviews" \
            -H "Content-Type: application/json" \
            -w "%{http_code}" \
            -d "{\"product\": \"$product_id\", \"rating\": $rating, \"title\": \"$title\", \"comment\": \"$comment\"}")
    
    code=${response: -3}
    body=${response%???}
    
    if [ "$code" = "201" ]; then
        echo "✓ Review created"
    else
        echo "✗ Failed (HTTP $code)"
        echo "Error: $(echo $body | jq '.msg' 2>/dev/null || echo $body)"
    fi
    fi
else
    echo "✗ No products available to review"
fi

sleep 1

# 9. LOGOUT
echo ""
echo "STEP 9: Logout"
echo "=============="
response=$(curl -s -b "$COOKIE_JAR" -X GET "$API_BASE_URL/$API_VERSION/auth/logout" \
    -w "%{http_code}")

code=${response: -3}

if [ "$code" = "200" ]; then
    echo "✓ Logged out successfully"
else
    echo "✗ Logout failed (HTTP $code)"
fi

rm -f "$COOKIE_JAR"

echo ""
echo "╔════════════════════════════════════════╗"
echo "║   Test Complete!                       ║"
echo "╚════════════════════════════════════════╝"
echo ""
