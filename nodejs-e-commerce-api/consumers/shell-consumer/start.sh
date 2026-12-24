#!/bin/bash
#
# MAIN MENU - E-COMMERCE API TESTING
#
# Interactive menu for testing all E-Commerce API endpoints.
# This script provides navigation to all API request scripts.
#
# Usage: ./start.sh
#
# Features:
#   - Menu-driven navigation
#   - Automatic token management
#   - Support for all API endpoints
#   - Response formatting with jq
#   - Interactive user prompts
#
# Requirements:
#   - curl command
#   - bash shell
#   - .env file with API configuration
#

# Source common functions and environment
# (api-commons.sh will source ../../.env and set API_BASE_URL and COOKIE_JAR)
. ./api-commons.sh

# Display welcome banner
show_welcome() {
    display_separator
    printf "╔════════════════════════════════════════╗\n"
    printf "║   E-COMMERCE API - TESTING SUITE      ║\n"
    printf "║                                        ║\n"
    printf "║   Server: %s:%s\n" "$APP_URL" "$APP_PORT"
    printf "║   API Version: %s\n" "$API_VERSION"
    printf "║                                        ║\n"
    printf "║   Press 'x' at any time to go back    ║\n"
    printf "╚════════════════════════════════════════╝\n"
    display_separator
}

# Main menu loop
while true; do
    display_separator
    printf "MAIN MENU\n"
    printf "\n1. ► Authentication       (Register, Login, Logout)\n"
    printf "2. ► User Management      (CRUD operations)\n"
    printf "3. ► Products             (Browse & Manage)\n"
    printf "4. ► Reviews              (Product reviews)\n"
    printf "5. ► Orders               (Create & Manage)\n"
    printf "6. ► API Status           (Health check)\n"
    printf "\nAuth Status: "
    
    if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
        printf "✓ Authenticated\n"
    else
        printf "✗ Not authenticated\n"
    fi
    
    printf "\nx. ► Exit\n"
    printf "\nEnter your choice: "
    read -r category_choice
    
    if [ "$category_choice" = "x" ]; then
        display_separator
        printf "Thank you for using E-Commerce API Testing Suite!\n"
        printf "Exiting...\n"
        display_separator
        break
    fi

    case $category_choice in
    1)
        # ====== AUTHENTICATION MENU ======
        while true; do
            display_separator
            printf "AUTHENTICATION\n"
            printf "\n1. ► Register User    (Create new account)\n"
            printf "2. ► Login            (Authenticate & get token)\n"
            printf "3. ► Logout           (Clear authentication)\n"
            printf "\nToken Status: "
            
            if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
                printf "✓ Authenticated\n"
            else
                printf "✗ Not authenticated\n"
            fi
            
            printf "\nx. ► Back to Main Menu\n"
            printf "\nEnter your choice: "
            read -r auth_choice
            
            if [ "$auth_choice" = "x" ]; then
                break
            fi

            case $auth_choice in
            1)
                source ./api-auth.sh
                post_register_user
                ;;
            2)
                source ./api-auth.sh
                post_login_user
                ;;
            3)
                source ./api-auth.sh
                post_logout_user
                ;;
            *)
                print_error "Invalid choice"
                read -rp "Press enter to continue ..."
                ;;
            esac
        done
        ;;
    2)
        # ====== USER MANAGEMENT MENU ======
        while true; do
            display_separator
            printf "USER MANAGEMENT\n"
            printf "\n1. ► Get All Users         (List all users)\n"
            printf "2. ► Show Current User     (Get your profile)\n"
            printf "3. ► Get Single User       (By user ID)\n"
            printf "4. ► Update User Profile   (Edit user info)\n"
            printf "5. ► Update Password       (Change password)\n"
            printf "\nToken Status: "
            
            if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
                printf "✓ Authenticated\n"
            else
                printf "✗ Not authenticated\n"
            fi
            
            printf "\nx. ► Back to Main Menu\n"
            printf "\nEnter your choice: "
            read -r user_choice
            
            if [ "$user_choice" = "x" ]; then
                break
            fi

            case $user_choice in
            1)
                source ./api-users.sh
                get_all_users
                ;;
            2)
                source ./api-users.sh
                get_show_current_user
                ;;
            3)
                source ./api-users.sh
                get_single_user
                ;;
            4)
                source ./api-users.sh
                patch_update_user
                ;;
            5)
                source ./api-users.sh
                patch_update_user_password
                ;;
            *)
                print_error "Invalid choice"
                read -rp "Press enter to continue ..."
                ;;
            esac
        done
        ;;
    3)
        # ====== PRODUCTS MENU ======
        while true; do
            display_separator
            printf "PRODUCTS\n"
            printf "\n1. ► Get All Products      (Browse products)\n"
            printf "2. ► Get Single Product    (View details)\n"
            printf "3. ► Create Product        (Admin only)\n"
            printf "4. ► Update Product        (Admin only)\n"
            printf "5. ► Delete Product        (Admin only)\n"
            printf "6. ► Upload Image          (Admin only)\n"
            printf "\nToken Status: "
            
            if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
                printf "✓ Authenticated\n"
            else
                printf "✗ Not authenticated\n"
            fi
            
            printf "\nx. ► Back to Main Menu\n"
            printf "\nEnter your choice: "
            read -r product_choice
            
            if [ "$product_choice" = "x" ]; then
                break
            fi

            case $product_choice in
            1)
                source ./api-products.sh
                get_all_products
                ;;
            2)
                source ./api-products.sh
                get_single_product
                ;;
            3)
                source ./api-products.sh
                create_product
                ;;
            4)
                source ./api-products.sh
                update_product
                ;;
            5)
                source ./api-products.sh
                delete_product
                ;;
            6)
                source ./api-products.sh
                upload_product_image
                ;;
            *)
                print_error "Invalid choice"
                read -rp "Press enter to continue ..."
                ;;
            esac
        done
        ;;
    4)
        # ====== REVIEWS MENU ======
        while true; do
            display_separator
            printf "REVIEWS\n"
            printf "\n1. ► Get All Reviews       (Browse reviews)\n"
            printf "2. ► Get Product Reviews   (By product)\n"
            printf "3. ► Create Review         (Authenticated)\n"
            printf "4. ► Update Review         (Owner/Admin)\n"
            printf "5. ► Delete Review         (Owner/Admin)\n"
            printf "\nToken Status: "
            
            if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
                printf "✓ Authenticated\n"
            else
                printf "✗ Not authenticated\n"
            fi
            
            printf "\nx. ► Back to Main Menu\n"
            printf "\nEnter your choice: "
            read -r review_choice
            
            if [ "$review_choice" = "x" ]; then
                break
            fi

            case $review_choice in
            1)
                source ./api-reviews.sh
                get_all_reviews
                ;;
            2)
                source ./api-reviews.sh
                get_product_reviews
                ;;
            3)
                source ./api-reviews.sh
                create_review
                ;;
            4)
                source ./api-reviews.sh
                update_review
                ;;
            5)
                source ./api-reviews.sh
                delete_review
                ;;
            *)
                print_error "Invalid choice"
                read -rp "Press enter to continue ..."
                ;;
            esac
        done
        ;;
    5)
        # ====== ORDERS MENU ======
        while true; do
            display_separator
            printf "ORDERS\n"
            printf "\n1. ► Get All Orders        (Admin only)\n"
            printf "2. ► Get My Orders         (Your orders)\n"
            printf "3. ► Get Order Details     (Order info)\n"
            printf "4. ► Create Order          (Authenticated)\n"
            printf "5. ► Update Status         (Admin only)\n"
            printf "6. ► Calculate Total       (Utility)\n"
            printf "\nToken Status: "
            
            if [ -f "$COOKIE_JAR" ] && [ -s "$COOKIE_JAR" ]; then
                printf "✓ Authenticated\n"
            else
                printf "✗ Not authenticated\n"
            fi
            
            printf "\nx. ► Back to Main Menu\n"
            printf "\nEnter your choice: "
            read -r order_choice
            
            if [ "$order_choice" = "x" ]; then
                break
            fi

            case $order_choice in
            1)
                source ./api-orders.sh
                get_all_orders
                ;;
            2)
                source ./api-orders.sh
                get_my_orders
                ;;
            3)
                source ./api-orders.sh
                get_order_details
                ;;
            4)
                source ./api-orders.sh
                create_order
                ;;
            5)
                source ./api-orders.sh
                update_order_status
                ;;
            6)
                source ./api-orders.sh
                calculate_order_total
                ;;
            *)
                print_error "Invalid choice"
                read -rp "Press enter to continue ..."
                ;;
            esac
        done
        ;;
    6)
        # ====== API STATUS CHECK ======
        display_separator
        printf "API STATUS CHECK\n"
        
        headers_file=$(mktemp)
        body_file=$(mktemp)
        
        printf "\nPinging API server at: %s:%s\n" "$APP_URL" "$APP_PORT"
        printf "API Version: %s\n\n" "$API_VERSION"
        
        response=$(
            curl --silent \
                --max-time 5 \
                --request GET \
                --location "http://$APP_URL:$APP_PORT/" \
                --write-out "%{http_code}" \
                -o "$body_file" \
                -D "$headers_file" 2>&1
        )
        
        if [ "$response" = "200" ]; then
            print_success "API Server is running"
            printf "Response: "
            cat "$body_file"
            printf "\n"
        else
            print_error "API Server is not responding"
            printf "Status Code: %s\n" "$response"
            printf "\nMake sure the API server is running:\n"
            printf "  npm run dev  (development)\n"
            printf "  npm start    (production)\n\n"
            printf "Check configuration in .env:\n"
            printf "  APP_URL=%s\n" "$APP_URL"
            printf "  APP_PORT=%s\n" "$APP_PORT"
        fi
        
        rm -f "$headers_file" "$body_file"
        
        printf "\nPress enter to continue ..."
        read -r
        ;;
    *)
        print_error "Invalid choice"
        read -rp "Press enter to continue ..."
        ;;
    esac
done
