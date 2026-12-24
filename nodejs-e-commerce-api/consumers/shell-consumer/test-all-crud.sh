#!/bin/bash

##############################################################################
# E-Commerce API - Complete CRUD Test Suite
#
# Tests all CRUD operations for 4 users:
# - admin: Creates and manages products
# - user1, user2, user3: Create orders and reviews
#
# Each user: register, login, crud operations, logout
##############################################################################

set +e

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

API_URL="http://localhost:5000/api/v1"
TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0
declare -a FAILED_TESTS_LIST

##############################################################################
# UTILITY
##############################################################################

log_header() {
    echo ""
    echo -e "${BLUE}========================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}========================================${NC}"
}

log_test() {
    echo -e "${YELLOW}[TEST]${NC} $1"
    ((TOTAL_TESTS++))
}

log_pass() {
    echo -e "${GREEN}✓${NC} $1"
    ((PASSED_TESTS++))
}

log_fail() {
    echo -e "${RED}✗${NC} $1"
    ((FAILED_TESTS++))
    FAILED_TESTS_LIST+=("$1")
}

check_http() {
    local http_code=$1
    local expected=$2
    local msg=$3
    
    if [ "$http_code" = "$expected" ]; then
        log_pass "$msg (HTTP $http_code)"
        return 0
    else
        log_fail "$msg (Expected $expected, got $http_code)"
        return 1
    fi
}

##############################################################################
# DATABASE
##############################################################################

clear_database() {
    log_header "Clearing Database"
    
    (cd ../../ && node << 'SCRIPT'
const mongoose = require('mongoose');
require('dotenv').config();

(async () => {
  try {
    await mongoose.connect(process.env.MONGO_URI);
    
    const User = require('./models/User');
    const Product = require('./models/Product');
    const Order = require('./models/Order');
    const Review = require('./models/Review');
    
    await User.deleteMany({});
    await Product.deleteMany({});
    await Order.deleteMany({});
    await Review.deleteMany({});
    
    console.log('✓ Database cleared');
    process.exit(0);
  } catch (err) {
    console.error('✗ Error:', err.message);
    process.exit(1);
  }
})();
SCRIPT
    )
}

make_admin() {
    local email=$1
    
    (cd ../../ && node << SCRIPT
const mongoose = require('mongoose');
require('dotenv').config();

(async () => {
  try {
    await mongoose.connect(process.env.MONGO_URI);
    
    const User = require('./models/User');
    await User.findOneAndUpdate(
      { email: '$email' },
      { role: 'admin' }
    );
    
    console.log('✓ Admin role set');
    process.exit(0);
  } catch (err) {
    console.error('Error:', err.message);
    process.exit(1);
  }
})();
SCRIPT
    )
}

##############################################################################
# TEST WORKFLOW
##############################################################################

test_user() {
    local name=$1
    local email=$2
    local pass=$3
    local is_admin=$4
    
    log_header "User: $name"
    
    local jar="./jar_$name"
    local prods=()
    
    # 1. REGISTER
    log_test "Register"
    local res=$(curl -s -m 10 -c "$jar" -X POST "$API_URL/auth/register" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"name\": \"$name\", \"email\": \"$email\", \"password\": \"$pass\"}")
    local code=${res: -3}
    local body=${res%???}
    check_http "$code" "201" "Register $name"
    
    # 2. LOGIN
    log_test "Login"
    res=$(curl -s -m 10 -b "$jar" -c "$jar" -X POST "$API_URL/auth/login" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"email\": \"$email\", \"password\": \"$pass\"}")
    code=${res: -3}
    body=${res%???}
    check_http "$code" "200" "Login $name"
    
    local role=$(echo "$body" | jq -r '.user.role // "user"')
    echo "   Role: $role"
    
    # 3. GET PROFILE
    log_test "Get profile"
    res=$(curl -s -m 10 -b "$jar" -X GET "$API_URL/users/showMe" -w "%{http_code}")
    code=${res: -3}
    check_http "$code" "200" "Get profile"
    sleep 0.5
    
    # 4-5. CREATE PRODUCTS (admin only)
    if [ "$role" = "admin" ]; then
        for i in 1 2; do
            log_test "Create product $i"
            res=$(curl -s -m 10 -b "$jar" -X POST "$API_URL/products" \
                -H "Content-Type: application/json" \
                -w "%{http_code}" \
                -d "{\"name\": \"Prod$i\", \"price\": $((99 + i * 10)), \"description\": \"Test\", \"category\": \"office\", \"company\": \"ikea\", \"inventory\": 10}")
            code=${res: -3}
            body=${res%???}
            check_http "$code" "201" "Create product $i"
            sleep 0.5
            
            local pid=$(echo "$body" | jq -r '.product._id // empty')
            if [ -n "$pid" ]; then
                prods+=("$pid")
                echo "   Created: $pid"
            fi
        done
    fi
    
    # 6. GET PRODUCTS
    log_test "Get all products"
    res=$(curl -s -m 10 -X GET "$API_URL/products" -w "%{http_code}")
    code=${res: -3}
    check_http "$code" "200" "Get products"
    sleep 0.5
    
    # 7. UPDATE PRODUCT (admin only)
    if [ "$role" = "admin" ] && [ ${#prods[@]} -gt 0 ]; then
        log_test "Update product"
        res=$(curl -s -m 10 -b "$jar" -X PATCH "$API_URL/products/${prods[0]}" \
            -H "Content-Type: application/json" \
            -w "%{http_code}" \
            -d "{\"price\": 199.99}")
        code=${res: -3}
        check_http "$code" "200" "Update product"
        sleep 0.5
    fi
    
    # 8. CREATE ORDER
    if [ ${#prods[@]} -gt 0 ]; then
        log_test "Create order"
        res=$(curl -s -m 10 -b "$jar" -X POST "$API_URL/orders" \
            -H "Content-Type: application/json" \
            -w "%{http_code}" \
            -d "{\"items\": [{\"product\": \"${prods[0]}\", \"amount\": 2}], \"tax\": 10, \"shippingFee\": 5}")
        code=${res: -3}
        body=${res%???}
        check_http "$code" "201" "Create order"
        sleep 0.5
        
        local oid=$(echo "$body" | jq -r '.order._id // empty')
        if [ -n "$oid" ]; then
            echo "   Order: $oid"
        fi
    fi
    
    # 9. GET ORDERS
    if [ "$role" = "admin" ]; then
        log_test "Get all orders (admin)"
        res=$(curl -s -m 10 -b "$jar" -X GET "$API_URL/orders" -w "%{http_code}")
        code=${res: -3}
        check_http "$code" "200" "Get all orders"
    else
        log_test "Get my orders (user)"
        res=$(curl -s -m 10 -b "$jar" -X GET "$API_URL/orders/showAllMyOrders" -w "%{http_code}")
        code=${res: -3}
        check_http "$code" "200" "Get my orders"
    fi
    sleep 0.5
    
    # 10. CREATE REVIEW
    if [ ${#prods[@]} -gt 0 ]; then
        log_test "Create review"
        res=$(curl -s -m 10 -b "$jar" -X POST "$API_URL/reviews" \
            -H "Content-Type: application/json" \
            -w "%{http_code}" \
            -d "{\"product\": \"${prods[0]}\", \"rating\": 4, \"title\": \"Good\", \"comment\": \"Nice product\"}")
        code=${res: -3}
        check_http "$code" "201" "Create review"
        sleep 0.5
    fi
    
    # 11. GET REVIEWS
    if [ ${#prods[@]} -gt 0 ]; then
        log_test "Get reviews"
        res=$(curl -s -m 10 -X GET "$API_URL/reviews?product=${prods[0]}" -w "%{http_code}")
        code=${res: -3}
        check_http "$code" "200" "Get reviews"
        sleep 0.5
    fi
    
    # 12. UPDATE PROFILE
    log_test "Update profile"
    res=$(curl -s -m 10 -b "$jar" -X PATCH "$API_URL/users/updateUser" \
        -H "Content-Type: application/json" \
        -w "%{http_code}" \
        -d "{\"name\": \"${name}Updated\", \"email\": \"$email\"}")
    code=${res: -3}
    check_http "$code" "200" "Update profile"
    sleep 0.5
    
    # 13. DELETE PRODUCT (admin only)
    if [ "$role" = "admin" ] && [ ${#prods[@]} -gt 1 ]; then
        log_test "Delete product"
        res=$(curl -s -m 10 -b "$jar" -X DELETE "$API_URL/products/${prods[1]}" -w "%{http_code}")
        code=${res: -3}
        check_http "$code" "200" "Delete product"
        sleep 0.5
    fi
    
    # 14. LOGOUT
    log_test "Logout"
    res=$(curl -s -m 10 -b "$jar" -c "$jar" -X GET "$API_URL/auth/logout" -w "%{http_code}")
    code=${res: -3}
    check_http "$code" "200" "Logout"
    
    rm -f "$jar"
}

##############################################################################
# RESULTS
##############################################################################

print_results() {
    log_header "RESULTS"
    
    echo ""
    echo "Total:  $TOTAL_TESTS"
    echo -e "${GREEN}Passed: $PASSED_TESTS${NC}"
    echo -e "${RED}Failed: $FAILED_TESTS${NC}"
    echo ""
    
    if [ $FAILED_TESTS -gt 0 ]; then
        echo -e "${RED}Failed:${NC}"
        for t in "${FAILED_TESTS_LIST[@]}"; do
            echo -e "  ${RED}✗${NC} $t"
        done
        return 1
    else
        echo -e "${GREEN}✓ All tests passed!${NC}"
        return 0
    fi
}

##############################################################################
# MAIN
##############################################################################

main() {
    clear_database
    
    # Test users: name, email, password
    test_user "admin" "admin@test.dd" "Admin123" "true"
    make_admin "admin@test.dd"
    sleep 3
    
    test_user "user1" "user1@test.dd" "User1123" "false"
    sleep 3
    
    test_user "user2" "user2@test.dd" "User2123" "false"
    sleep 3
    
    test_user "user3" "user3@test.dd" "User3123" "false"
    
    print_results
}

main
