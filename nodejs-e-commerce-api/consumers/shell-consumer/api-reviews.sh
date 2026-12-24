#!/bin/bash
export COOKIE_JAR
#
# REVIEWS API - HTTP REQUEST MESSAGES
#
# Functions:
#   - get_all_reviews()       | GET all reviews (paginated)
#   - get_product_reviews()   | GET reviews for specific product
#   - create_review()         | POST new review (authenticated)
#   - update_review()         | PATCH review (owner or admin)
#   - delete_review()         | DELETE review (owner or admin)
#
# Features:
#   - Automatic product rating calculation
#   - Review filtering by rating
#   - Pagination support
#   - Authentication required for create/update/delete
#

# Source common functions and environment
# (api-commons.sh will source ../../.env automatically)
. ./api-commons.sh

API_PATH="$API_BASE_URL/$API_VERSION/reviews"

##############################################################################
# GET ALL REVIEWS
# Endpoint: GET /api/v1/reviews
# Auth: None (public)
# Pagination: Supports page, limit, sort parameters
# Returns: Array of all reviews with pagination
##############################################################################
get_all_reviews() {
    display_separator
    printf "GET ALL REVIEWS\n"
    printf "\nOptions:\n"
    printf "1. Get all reviews (default)\n"
    printf "2. Get reviews for specific product\n"
    printf "3. Get reviews with specific rating\n"
    printf "\nEnter choice: "
    read -r review_choice
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    local url="$API_PATH"
    
    case $review_choice in
    1)
        url="$API_PATH?page=1&limit=20"
        ;;
    2)
        printf "Enter product ID: "
        read -r product_id
        url="$API_PATH?product=$product_id"
        ;;
    3)
        printf "Enter minimum rating (1-5): "
        read -r rating
        url="$API_PATH?rating=$rating"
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
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET All Reviews"
}

##############################################################################
# GET REVIEWS FOR PRODUCT
# Endpoint: GET /api/v1/reviews?product=:productId
# Auth: None (public)
# Parameters: Product ID
# Returns: Array of reviews for specific product
# Useful: See all reviews and ratings for a product
##############################################################################
get_product_reviews() {
    display_separator
    printf "GET REVIEWS FOR PRODUCT\n"
    printf "\nEnter product ID: "
    read -r product_id
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH?product=$product_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "GET" "GET Product Reviews: $product_id"
}

##############################################################################
# CREATE REVIEW
# Endpoint: POST /api/v1/reviews
# Auth: Required (must be logged in)
# Body: title, comment, rating (1-5), product
# Returns: Created review object
# Note: Automatically updates product average rating
##############################################################################
create_review() {
    display_separator
    printf "CREATE NEW REVIEW (Authentication Required)\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nReview Details:\n"
    printf "Product ID: "
    read -r product_id
    printf "Title: "
    read -r review_title
    printf "Comment: "
    read -r review_comment
    
    # Rating enum with visual display
    printf "\nRating (choose from list):\n"
    printf "  1. ⭐ 1 star   (Poor)\n"
    printf "  2. ⭐⭐ 2 stars (Fair)\n"
    printf "  3. ⭐⭐⭐ 3 stars (Good)\n"
    printf "  4. ⭐⭐⭐⭐ 4 stars (Very Good)\n"
    printf "  5. ⭐⭐⭐⭐⭐ 5 stars (Excellent)\n"
    printf "Select (1-5): "
    read -r review_rating
    
    # Validate rating
    if [ "$review_rating" -lt 1 ] || [ "$review_rating" -gt 5 ]; then
        print_error "Rating must be between 1 and 5"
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
                \"title\": \"$review_title\",
                \"comment\": \"$review_comment\",
                \"rating\": $review_rating,
                \"product\": \"$product_id\"
            }"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "POST" "CREATE Review"
}

##############################################################################
# UPDATE REVIEW
# Endpoint: PATCH /api/v1/reviews/:id
# Auth: Required (must be review owner or admin)
# Parameters: Review ID
# Body: title, comment, rating (can update any field)
# Returns: Updated review object
##############################################################################
update_review() {
    display_separator
    printf "UPDATE REVIEW (Must be owner or admin)\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nEnter review ID: "
    read -r review_id
    printf "New title (or press enter to skip): "
    read -r review_title
    printf "New comment (or press enter to skip): "
    read -r review_comment
    printf "New rating 1-5 (or press enter to skip): "
    read -r review_rating
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    local data="{}"
    
    # Build dynamic JSON with only provided fields
    if [ -n "$review_title" ] || [ -n "$review_comment" ] || [ -n "$review_rating" ]; then
        data="{"
        first=true
        
        if [ -n "$review_title" ]; then
            data="$data\"title\": \"$review_title\""
            first=false
        fi
        
        if [ -n "$review_comment" ]; then
            if [ "$first" = false ]; then data="$data,"; fi
            data="$data\"comment\": \"$review_comment\""
            first=false
        fi
        
        if [ -n "$review_rating" ]; then
            if [ "$first" = false ]; then data="$data,"; fi
            data="$data\"rating\": $review_rating"
        fi
        
        data="$data}"
    fi
    
    response=$(
        curl --silent \
            --request PATCH \
            --location "$API_PATH/$review_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "$data"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "PATCH" "UPDATE Review: $review_id"
}

##############################################################################
# DELETE REVIEW
# Endpoint: DELETE /api/v1/reviews/:id
# Auth: Required (must be review owner or admin)
# Parameters: Review ID
# Returns: Success message
# Note: Updates product average rating automatically
##############################################################################
delete_review() {
    display_separator
    printf "DELETE REVIEW (Must be owner or admin)\n"
    
    if [ ! -f "$COOKIE_JAR" ] || [ ! -s "$COOKIE_JAR" ]; then
        print_error "Not authenticated. Please login first."
        return
    fi
    
    printf "\nEnter review ID to delete: "
    read -r review_id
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
            --location "$API_PATH/$review_id" \
            --write-out "%{http_code}" \
            --output "$body_file" \
            --header 'Content-Type: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )
    
    handle_response "$response" "$headers_file" "$body_file" "DELETE" "DELETE Review: $review_id"
}
