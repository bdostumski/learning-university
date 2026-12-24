#!/bin/bash
export COOKIE_JAR
#
# ORDERS API - HTTP REQUEST MESSAGES
#
# Functions:
#   - get_all_orders()        | GET all orders (admin only, all users)
#   - get_my_orders()         | GET current user's orders
#   - get_order_details()     | GET single order details
#   - create_order()          | POST new order (authenticated)
#   - update_order_status()   | PATCH order status (admin only)
#   - calculate_order_total() | GET order total calculation
#
# Features:
#   - Order creation with line items
#   - Order status tracking (pending, completed, canceled, etc.)
#   - Admin order management
#   - Order total calculation
#   - User-specific order retrieval
#

# Source common functions and environment
# (api-commons.sh will source ../../.env automatically)
. ./api-commons.sh

API_PATH="$API_BASE_URL/$API_VERSION/orders"

##############################################################################
# GET ALL ORDERS (Admin only)
# Endpoint: GET /api/v1/orders/admin/allOrders
# Auth: Required (must be admin)
# Pagination: Supports page, limit parameters
# Returns: Array of all orders from all users
##############################################################################
get_all_orders() {
    display_separator
    printf "GET ALL ORDERS (Admin only)\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/admin/allOrders?page=1&limit=20" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET All Orders (Admin)"
}

##############################################################################
# GET MY ORDERS
# Endpoint: GET /api/v1/orders/myOrders
# Auth: Required (authenticated user)
# Pagination: Supports page, limit parameters
# Returns: Array of orders for current logged-in user
##############################################################################
get_my_orders() {
    display_separator
    printf "GET MY ORDERS\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/myOrders?page=1&limit=10" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET My Orders"
}

##############################################################################
# GET ORDER DETAILS
# Endpoint: GET /api/v1/orders/:id
# Auth: Required (must be order owner or admin)
# Parameters: Order ID
# Returns: Single order object with line items and totals
##############################################################################
get_order_details() {
    display_separator
    printf "GET ORDER DETAILS\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nEnter order ID: "
    read -r order_id
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/$order_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET Order Details: $order_id"
}

##############################################################################
# CREATE ORDER
# Endpoint: POST /api/v1/orders
# Auth: Required (authenticated user)
# Body: items array with product and quantity, shipping address, payment method
# Returns: Created order object with order number
# Note: Items array structure: [{product: id, quantity: number}, ...]
##############################################################################
create_order() {
    display_separator
    printf "CREATE NEW ORDER\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nOrder Details:\n"
    printf "Number of items: "
    read -r num_items
    
    # Build items array with amount (quantity * price)
    local items_json="["
    for ((i = 1; i <= num_items; i++)); do
        printf "\nItem %d:\n" "$i"
        printf "  Product ID: "
        read -r product_id
        printf "  Quantity: "
        read -r quantity
        printf "  Price per unit: "
        read -r price
        
        # Calculate amount (quantity * price)
        amount=$(echo "$quantity * $price" | bc)
        
        if [ $i -gt 1 ]; then
            items_json="$items_json,"
        fi
        items_json="$items_json{\"product\":\"$product_id\",\"amount\":$amount}"
    done
    items_json="$items_json]"
    
    # Tax and Shipping Fee
    printf "\nTax amount: "
    read -r tax
    printf "Shipping fee: "
    read -r shippingFee
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request POST \
            --location "$API_PATH" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "{
                \"items\": $items_json,
                \"tax\": $tax,
                \"shippingFee\": $shippingFee
            }"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "POST" "CREATE Order"
}

##############################################################################
# UPDATE ORDER STATUS
# Endpoint: PATCH /api/v1/orders/:id
# Auth: Required (must be admin)
# Parameters: Order ID
# Body: status (pending, completed, canceled, shipped)
# Returns: Updated order object
# Note: Only admin can change order status
##############################################################################
update_order_status() {
    display_separator
    printf "UPDATE ORDER STATUS (Admin only)\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nEnter order ID: "
    read -r order_id
    printf "\nOrder Status options (choose from list):\n"
    printf "  1. pending    (Order received, awaiting processing)\n"
    printf "  2. failed     (Payment or processing failed)\n"
    printf "  3. paid       (Payment confirmed)\n"
    printf "  4. delivered  (Order delivered to customer)\n"
    printf "  5. canceled   (Order canceled by customer or admin)\n"
    printf "\nSelect status (1-5): "
    read -r status_choice
    
    local new_status=""
    case $status_choice in
    1) new_status="pending" ;;
    2) new_status="failed" ;;
    3) new_status="paid" ;;
    4) new_status="delivered" ;;
    5) new_status="canceled" ;;
    *) 
        print_error "Invalid status choice"
        return
        ;;
    esac
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request PATCH \
            --location "$API_PATH/$order_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "{
                \"status\": \"$new_status\"
            }"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "PATCH" "UPDATE Order Status: $order_id"
}

##############################################################################
# CALCULATE ORDER TOTAL
# Endpoint: GET /api/v1/orders/calculateTotal
# Auth: None (utility endpoint)
# Parameters: items array (product, quantity)
# Returns: Calculated total with tax and shipping
# Note: Helper endpoint to calculate totals before checkout
##############################################################################
calculate_order_total() {
    display_separator
    printf "CALCULATE ORDER TOTAL\n"
    printf "\nNumber of items: "
    read -r num_items
    
    # Build items array
    local items_json="["
    local total_quantity=0
    
    for ((i = 1; i <= num_items; i++)); do
        printf "\nItem %d:\n" "$i"
        printf "  Product ID: "
        read -r product_id
        printf "  Price: "
        read -r price
        printf "  Quantity: "
        read -r quantity
        
        if [ $i -gt 1 ]; then
            items_json="$items_json,"
        fi
        items_json="$items_json{\"product\":\"$product_id\",\"price\":$price,\"quantity\":$quantity}"
        total_quantity=$((total_quantity + quantity))
    done
    items_json="$items_json]"
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request POST \
            --location "$API_PATH/calculateTotal" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            --data-raw "{
                \"items\": $items_json
            }"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "POST" "Calculate Order Total"
}
