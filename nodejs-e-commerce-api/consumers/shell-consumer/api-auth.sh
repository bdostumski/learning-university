#!/bin/bash
export COOKIE_JAR
#
# AUTHENTICATION REQUEST MESSAGES
#
# Functions:
#   - post_register_user | Register a new user account
#   - post_login_user    | Login and get JWT token (saves to cookie jar)
#   - post_logout_user   | Logout and clear cookies
#
# Features:
#   - Cookie jar for HTTP-only cookie storage
#   - Automatic cookie loading for authenticated requests
#   - Cookie persistence across requests
#

# Source common functions and environment
# (api-commons.sh will source ../../.env and set API_BASE_URL and COOKIE_JAR)
. ./api-commons.sh

##############################################################################
# REGISTER NEW USER
# Endpoint: POST /auth/register
# Auth: None (public)
# Body: name, email, password
# Returns: JWT token saved to cookie jar
# Note: First user registered becomes admin, rest are regular users
##############################################################################
post_register_user() {
    display_separator
    printf "REGISTER NEW USER\n"
    printf "\nEnter user details:\n"
    printf "Username: "
    read -r username
    printf "Email: "
    read -r email
    printf "Password (at least 8 characters): "
    read -rs password
    printf "\nConfirm Password: "
    read -rs password_confirm
    printf "\n"
    
    if [ "$password" != "$password_confirm" ]; then
        print_error "Passwords do not match"
        return
    fi

    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(curl --silent \
        --request POST \
        --location "$API_BASE_URL/$API_VERSION/auth/register" \
        --write-out "%{http_code}" \
        --output "$body_file" \
        --header 'Content-Type: application/json' \
        --header 'Accept: application/json' \
        --dump-header "$headers_file" \
        -c "$COOKIE_JAR" \
        --data-raw "{
            \"name\": \"$username\",
            \"email\": \"$email\",
            \"password\": \"$password\"
        }")

    # Display response
    display_separator
    printf "REQUEST: POST\n"
    printf "ENDPOINT: POST /auth/register\n"
    printf "\nHTTP Status Code: %s\n" "$response"
    
    printf "\nResponse Body:\n"
    printf "= = = = = = = = = = = = = = = = = = = = =\n"
    format_json_output "$body_file"
    
    # Check if cookies were saved
    if [ -s "$headers_file" ]; then
        printf "\n\nSet-Cookie Headers:\n"
        printf "= = = = = = = = = = = = = = = = = = = = =\n"
        grep -i '^set-cookie:' "$headers_file" || printf "No cookies set\n"
        
        if grep -q '^set-cookie:' "$headers_file"; then
            printf "\n✓ Cookies saved to jar\n"
        fi
    fi
    
    rm -f "$headers_file" "$body_file"
    
    display_separator
    printf "Press enter to continue ...\n"
    read -r
}

##############################################################################
# LOGIN USER
# Endpoint: POST /auth/login
# Auth: None (public)
# Body: email, password
# Returns: JWT token saved to cookie jar
# Note: Token valid for 24 hours (JWT_LIFETIME)
##############################################################################
post_login_user() {
    display_separator
    printf "LOGIN USER\n"
    printf "\nEnter login credentials:\n"
    printf "Email: "
    read -r email
    printf "Password: "
    read -rs password
    printf "\n"

    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(curl --silent \
        --request POST \
        --location "$API_BASE_URL/$API_VERSION/auth/login" \
        --write-out "%{http_code}" \
        --output "$body_file" \
        --header 'Content-Type: application/json' \
        --header 'Accept: application/json' \
        --dump-header "$headers_file" \
        -c "$COOKIE_JAR" \
        --data-raw "{
            \"email\": \"$email\",
            \"password\": \"$password\"
        }")

    # Display response
    display_separator
    printf "REQUEST: POST\n"
    printf "ENDPOINT: POST /auth/login\n"
    printf "\nHTTP Status Code: %s\n" "$response"
    
    printf "\nResponse Body:\n"
    printf "= = = = = = = = = = = = = = = = = = = = =\n"
    format_json_output "$body_file"
    
    # Check if cookies were saved
    if [ -s "$headers_file" ]; then
        printf "\n\nSet-Cookie Headers:\n"
        printf "= = = = = = = = = = = = = = = = = = = = =\n"
        grep -i '^set-cookie:' "$headers_file" || printf "No cookies set\n"
        
        if grep -q '^set-cookie:' "$headers_file"; then
            printf "\n✓ Cookies saved to jar - You are now authenticated!\n"
        fi
    fi
    
    rm -f "$headers_file" "$body_file"
    
    display_separator
    printf "Press enter to continue ...\n"
    read -r
}

##############################################################################
# LOGOUT USER
# Endpoint: GET /auth/logout
# Auth: Required (must be logged in)
# Returns: Success message, clears cookies
##############################################################################
post_logout_user() {
    display_separator
    printf "LOGOUT USER\n"
    printf "\nLogging out...\n"

    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(curl --silent \
        --request GET \
        --location "$API_BASE_URL/$API_VERSION/auth/logout" \
        --write-out "%{http_code}" \
        --header 'Content-Type: application/json' \
        --header 'Accept: application/json' \
        --dump-header "$headers_file" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        --output "$body_file")

    handle_response "$response" "$headers_file" "$body_file" "GET" "GET /auth/logout"
    
    # Clear cookies from jar after logout
    if [ -f "$COOKIE_JAR" ]; then
        > "$COOKIE_JAR"  # Empty the file
        printf "\n✓ Cookies cleared from local jar\n"
    fi
}
