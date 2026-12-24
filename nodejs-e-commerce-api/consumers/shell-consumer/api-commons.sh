#!/bin/bash
#
# COMMON FUNCTIONS FOR API HTTP REQUESTS
#
# This script contains reusable functions used by all API request scripts.
# Functions provided:
#   - display_separator()    | Print visual separators
#   - print_success()        | Print success messages
#   - print_error()          | Print error messages
#   - format_json_output()   | Format JSON response with jq or raw
#   - extract_token()        | Extract JWT token from cookies
#   - handle_response()      | Display formatted HTTP responses
#
# Features:
#   - Automatic jq formatting if available
#   - Consistent response formatting
#   - Error handling and debugging
#   - Token extraction and storage
#

# Source environment and clean up APP_URL if needed
. ../../.env

# Fix APP_URL if it already contains protocol
if [[ "$APP_URL" == http* ]]; then
    API_BASE_URL="$APP_URL:$APP_PORT"
else
    API_BASE_URL="http://$APP_URL:$APP_PORT"
fi

# Export variables for use in functions
export API_BASE_URL

# Cookie jar file for storing HTTP-only cookies from API
COOKIE_JAR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/COOKIE_JAR"
export COOKIE_JAR

# Display formatted separator
display_separator() {
    printf "\n"
    printf "= = = = = = = = = = = = = = = = = = = = =\n"
}

# Print success message
print_success() {
    local message="$1"
    printf "\n✓ SUCCESS: %s\n" "$message"
}

# Print error message
print_error() {
    local message="$1"
    printf "\n✗ ERROR: %s\n" "$message"
}

# Format and display JSON output
format_json_output() {
    local json_file="$1"
    
    if [ -s "$json_file" ]; then
        if command -v jq &>/dev/null; then
            # Use jq for pretty-printed JSON
            jq . "$json_file" 2>/dev/null || cat "$json_file"
        else
            # Fall back to raw output if jq not installed
            cat "$json_file"
        fi
    fi
}

# Extract JWT token from set-cookie headers
extract_token() {
    local headers_file="$1"
    local token=""
    
    if [ -s "$headers_file" ]; then
        token=$(grep -i '^set-cookie:' "$headers_file" | awk -F'[=;]' '{print $2}' | head -1)
        if [ -n "$token" ]; then
            echo "$token"
            return 0
        fi
    fi
    return 1
}

# Main response handler - displays API response with formatting
handle_response() {
    local response="$1"
    local headers_file="$2"
    local body_file="$3"
    local request_type="${4:-GET}"
    local endpoint="${5:-API Endpoint}"
    
    display_separator
    printf "REQUEST: %s\n" "$request_type"
    printf "ENDPOINT: %s\n" "$endpoint"
    printf "\nHTTP Status Code: %s\n" "$response"
    
    # Display response body
    printf "\nResponse Body:\n"
    printf "= = = = = = = = = = = = = = = = = = = = =\n"
    format_json_output "$body_file"
    
    # Display cookies if available
    if [ -s "$headers_file" ]; then
        printf "\n\nSet-Cookie Headers:\n"
        printf "= = = = = = = = = = = = = = = = = = = = =\n"
        grep -i '^set-cookie:' "$headers_file" || printf "No cookies set\n"
    fi
    
    # Clean up temporary files
    rm -f "$headers_file" "$body_file"
    
    display_separator
    printf "Press enter to continue ...\n"
    read -r
}
