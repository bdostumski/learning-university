#!/bin/bash
export COOKIE_JAR
#
# Users Request Messages
#

# Source common functions and environment
# (api-commons.sh will source ../../.env and set API_BASE_URL and COOKIE_JAR)
. ./api-commons.sh

API_PATH="$API_BASE_URL/$API_VERSION/users"

get_all_users() {
    display_separator
    printf "GET ALL USERS\n"
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH" \
            --write-out "%{http_code}" --output "$body_file" \
            --header 'Content-Type: application/json' \
            --header 'Accept: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )

    handle_response "$response" "$headers_file" "$body_file" "GET" "GET All Users"
}

get_show_current_user() {
    display_separator
    printf "GET CURRENT USER\n"
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/showMe" \
            --write-out "%{http_code}" --output "$body_file" \
            --header 'Content-Type: application/json' \
            --header 'Accept: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )

    handle_response "$response" "$headers_file" "$body_file" "GET" "GET Current User"
}

get_single_user() {
    display_separator
    printf "GET SINGLE USER\n"
    printf "\nEnter user id: "
    read -r user_id
    printf "\n"

    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(
        curl --silent \
            --request GET \
            --location "$API_PATH/$user_id" \
            --write-out "%{http_code}" --output "$body_file" \
            --header 'Content-Type: application/json' \
            --header 'Accept: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR"
    )

    handle_response "$response" "$headers_file" "$body_file" "GET" "GET User: $user_id"
}

patch_update_user() {
    display_separator
    printf "UPDATE USER PROFILE\n"
    printf "\nNew Name (or press enter to skip): "
    read -r new_name
    printf "New Email (or press enter to skip): "
    read -r new_email
    
    local headers_file=$(mktemp)
    local body_file=$(mktemp)
    
    local data="{}"
    
    # Build dynamic JSON with only provided fields
    if [ -n "$new_name" ] || [ -n "$new_email" ]; then
        data="{"
        first=true
        
        if [ -n "$new_name" ]; then
            data="$data\"name\": \"$new_name\""
            first=false
        fi
        
        if [ -n "$new_email" ]; then
            if [ "$first" = false ]; then data="$data,"; fi
            data="$data\"email\": \"$new_email\""
        fi
        
        data="$data}"
    fi

    response=$(
        curl --silent \
            --request PATCH \
            --location "$API_PATH/updateUser" \
            --write-out "%{http_code}" --output "$body_file" \
            --header 'Content-Type: application/json' \
            --header 'Accept: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "$data"
    )

    handle_response "$response" "$headers_file" "$body_file" "PATCH" "UPDATE User Profile"
}

patch_update_user_password() {
    display_separator
    printf "UPDATE USER PASSWORD\n"
    printf "\nOld Password: "
    read -rs old_password
    printf "\nNew Password: "
    read -rs new_password
    printf "\nConfirm New Password: "
    read -rs confirm_password
    printf "\n"
    
    if [ "$new_password" != "$confirm_password" ]; then
        print_error "Passwords do not match"
        return
    fi

    local headers_file=$(mktemp)
    local body_file=$(mktemp)

    response=$(
        curl --silent \
            --request PATCH \
            --location "$API_PATH/updateUserPassword" \
            --write-out "%{http_code}" --output "$body_file" \
            --header 'Content-Type: application/json' \
            --header 'Accept: application/json' \
            --dump-header "$headers_file" \
            -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
            --data-raw "{
                \"oldPassword\": \"$old_password\",
                \"newPassword\": \"$new_password\"
            }"
    )

    handle_response "$response" "$headers_file" "$body_file" "PATCH" "UPDATE User Password"
}
