#!/bin/bash
export COOKIE_JAR
#
# PRODUCTS API - HTTP REQUEST MESSAGES
#
# Functions:
#   - get_all_products()      | GET all products (paginated, public)
#   - get_single_product()    | GET single product by ID (public)
#   - create_product()        | POST new product (admin only)
#   - update_product()        | PATCH product details (admin only)
#   - delete_product()        | DELETE product (admin only)
#   - upload_product_image()  | POST product image (admin only)
#
# Authentication:
#   - Some endpoints require authentication (login first)
#   - Admin endpoints require admin role
#   - Use login function from api-auth.sh first
#

# Source common functions and environment
# (api-commons.sh will source ../../.env automatically)
. ./api-commons.sh

API_PATH="$API_BASE_URL/$API_VERSION/products"

##############################################################################
# GET ALL PRODUCTS
# Endpoint: GET /api/v1/products
# Auth: None (public)
# Pagination: Supports query params (page, limit, sort, fields, keyword)
# Returns: Array of products with pagination info
##############################################################################
get_all_products() {
    display_separator
    printf "GET ALL PRODUCTS\n"
    printf "\nOptions:\n"
    printf "1. Get all products (default pagination)\n"
    printf "2. Get with custom page number\n"
    printf "3. Get with keyword search\n"
    printf "\nEnter choice: "
    read -r product_choice
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    local url="$API_PATH"
    
    case $product_choice in
    1)
        # Default: Get first page
        url="$API_PATH?page=1&limit=10"
        ;;
    2)
        printf "Enter page number: "
        read -r page
        url="$API_PATH?page=$page&limit=10"
        ;;
    3)
        printf "Enter search keyword: "
        read -r keyword
        url="$API_PATH?keyword=$keyword"
        ;;
    *)
        printf "Invalid choice\n"
        return
        ;;
    esac
    
    response=$(
        curl --silent \
            --request GET \
            --location "$url" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET All Products"
}

##############################################################################
# GET SINGLE PRODUCT
# Endpoint: GET /api/v1/products/:id
# Auth: None (public)
# Parameters: Product ID
# Returns: Single product details with reviews
##############################################################################
get_single_product() {
    display_separator
    printf "GET SINGLE PRODUCT\n"
    printf "\nEnter product ID: "
    read -r product_id
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/$product_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET Product: $product_id"
}

##############################################################################
# CREATE PRODUCT
# Endpoint: POST /api/v1/products
# Auth: Required (must be admin)
# Body: name, price, description, category, inventory, featured
# Returns: Created product object
##############################################################################
create_product() {
    display_separator
    printf "CREATE NEW PRODUCT (Admin only)\n"
    printf "\nProduct Details:\n"
    printf "Name: "
    read -r product_name
    printf "Price: "
    read -r product_price
    
    # Validate price is a number (can be decimal)
    if ! [[ "$product_price" =~ ^[0-9]+(\.[0-9]{1,2})?$ ]]; then
        print_error "Price must be a number (e.g., 10 or 10.99)"
        return
    fi
    
    printf "Description: "
    read -r product_desc
    
    # Category enum
    printf "\nCategory (choose from list):\n"
    printf "  1. office\n"
    printf "  2. kitchen\n"
    printf "  3. bedroom\n"
    printf "Select (1-3): "
    read -r category_choice
    case $category_choice in
        1) product_category="office" ;;
        2) product_category="kitchen" ;;
        3) product_category="bedroom" ;;
        *) product_category="office" ;;
    esac
    
    # Company enum
    printf "\nCompany (choose from list):\n"
    printf "  1. ikea\n"
    printf "  2. liddy\n"
    printf "  3. marcos\n"
    printf "Select (1-3): "
    read -r company_choice
    case $company_choice in
        1) product_company="ikea" ;;
        2) product_company="liddy" ;;
        3) product_company="marcos" ;;
        *) product_company="ikea" ;;
    esac
    
    printf "Inventory: "
    read -r product_inventory
    
    # Validate inventory is a number
    if ! [[ "$product_inventory" =~ ^[0-9]+$ ]]; then
        print_error "Inventory must be a number"
        return
    fi
    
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
                \"name\": \"$product_name\",
                \"price\": $product_price,
                \"description\": \"$product_desc\",
                \"category\": \"$product_category\",
                \"company\": \"$product_company\",
                \"inventory\": $product_inventory,
                \"featured\": false
            }"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "POST" "CREATE Product"
}

##############################################################################
# UPDATE PRODUCT
# Endpoint: PATCH /api/v1/products/:id
# Auth: Required (must be admin)
# Parameters: Product ID
# Body: Any product fields to update (name, price, description, etc.)
# Returns: Updated product object
##############################################################################
update_product() {
    display_separator
    printf "UPDATE PRODUCT (Admin only)\n"
    printf "\nEnter product ID: "
    read -r product_id
    printf "New product name (or press enter to skip): "
    read -r product_name
    printf "New price (or press enter to skip): "
    read -r product_price
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    local data="{}"
    
    # Build dynamic JSON object with only provided fields
    if [ -n "$product_name" ]; then
        data="{\"name\": \"$product_name\""
        if [ -n "$product_price" ]; then
            data="$data, \"price\": $product_price}"
        else
            data="$data}"
        fi
    elif [ -n "$product_price" ]; then
        data="{\"price\": $product_price}"
    fi
    
    response=$(
        curl --silent \
            --request PATCH \
            --location "$API_PATH/$product_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "$data"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "PATCH" "UPDATE Product: $product_id"
}

##############################################################################
# DELETE PRODUCT
# Endpoint: DELETE /api/v1/products/:id
# Auth: Required (must be admin)
# Parameters: Product ID
# Returns: Success message
##############################################################################
delete_product() {
    display_separator
    printf "DELETE PRODUCT (Admin only)\n"
    printf "\nEnter product ID to delete: "
    read -r product_id
    printf "Are you sure? (yes/no): "
    read -r confirm
    
    if [ "$confirm" != "yes" ]; then
        printf "Delete cancelled\n"
        return
    fi
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request DELETE \
            --location "$API_PATH/$product_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "DELETE" "DELETE Product: $product_id"
}

##############################################################################
# UPLOAD PRODUCT IMAGE
# Endpoint: POST /api/v1/products/uploadImage
# Auth: Required (must be admin)
# Body: FormData with image file
# Returns: Product object with image URL
##############################################################################
upload_product_image() {
    display_separator
    printf "UPLOAD PRODUCT IMAGE (Admin only)\n"
    printf "\nEnter product ID: "
    read -r product_id
    printf "Enter image file path: "
    read -r image_path
    
    if [ ! -f "$image_path" ]; then
        print_error "File not found: $image_path"
        return
    fi
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request POST \
            --location "$API_PATH/uploadImage" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --form "image=@$image_path" \
            --form "product=$product_id"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "POST" "UPLOAD Product Image"
}
