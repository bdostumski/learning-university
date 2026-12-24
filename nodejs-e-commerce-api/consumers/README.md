# 🌐 API CONSUMERS - Testing with External Tools

## Overview

This directory contains guides and instructions for testing the E-Commerce API using external API consumer tools instead of shell scripts. Choose your preferred tool:

- **HTTP Scripts** - Shell-based testing (see `shell-consumer/`)
- **Postman** - Visual API client with collections
- **Doom Emacs** - Editor-based REST client
- **cURL** - Command-line HTTP client
- **REST Client Extensions** - VS Code or other editors

---

## 📚 Table of Contents

1. [Quick Start](#quick-start)
2. [API Server Setup](#api-server-setup)
3. [Postman Guide](#postman-guide)
4. [Doom Emacs Guide](#doom-emacs-guide)
5. [cURL Examples](#curl-examples)
6. [REST Client Extensions](#rest-client-extensions)
7. [Authentication Flow](#authentication-flow)
8. [API Endpoints Reference](#api-endpoints-reference)
9. [Common Issues](#common-issues)

---

## 🚀 Quick Start

### 1. Start the API Server
```bash
cd nbu/nodejs-e-commerce-api
bash start.sh
```

**Expected:**
```
✓ MongoDB started successfully
✓ Server running on http://localhost:5000
✓ Database connected
```

### 2. Choose Your API Consumer

**For Visual Users:**
- Use **Postman** - Full-featured GUI, collections, environment variables
- Use **REST Client Extensions** - Lightweight, integrated with editor

**For Terminal/Editor Users:**
- Use **Doom Emacs** - Within your editor with `restclient` package
- Use **cURL** - Direct command-line requests

**For Shell Script Testing:**
- See `shell-consumer/` directory for automated shell scripts

### 3. Test Authentication
Make a login request to verify the server is working:

```
POST http://localhost:5000/api/v1/auth/login
Content-Type: application/json

{
  "email": "admin@test.com",
  "password": "admin123"
}
```

**Expected Response:**
```
HTTP/1.1 200 OK
Set-Cookie: token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

{
  "user": {
    "name": "admin",
    "userId": "...",
    "role": "admin"
  }
}
```

---

## 🖥️ API Server Setup

### Environment Variables
File: `nbu/nodejs-e-commerce-api/.env`

```env
# Server Configuration
APP_PORT=5000
APP_URL=http://localhost
API_VERSION=api/v1

# Database Configuration
MONGO_URI=mongodb://root:password@localhost:27017/e-commerce?authSource=admin
MONGO_INITDB_ROOT_USERNAME=root
MONGO_INITDB_ROOT_PASSWORD=password

# Security
JWT_SECRET=jwtSecret
JWT_LIFETIME=1d
NODE_ENV=development
```

### Base URL
```
http://localhost:5000/api/v1
```

### Headers (All Requests)
```
Content-Type: application/json
Accept: application/json
```

### Authentication Header
```
Cookie: token=<JWT_TOKEN_FROM_LOGIN>
```

---

## 🔥 Postman Guide

### Installation
1. Download [Postman](https://www.postman.com/downloads/)
2. Install and launch
3. Create new workspace or collection

### Environment Setup

#### Step 1: Create Environment
1. Click **Environments** (left sidebar)
2. Click **Create Environment**
3. Name: `E-Commerce API`
4. Add variables:

| Variable | Initial Value | Current Value |
|----------|---|---|
| `base_url` | `http://localhost:5000/api/v1` | `http://localhost:5000/api/v1` |
| `token` | (empty) | (empty) |
| `userId` | (empty) | (empty) |

#### Step 2: Select Environment
1. Top-right: Select **E-Commerce API** environment
2. Variables now available as `{{base_url}}`, `{{token}}`, etc.

### Authentication Setup

#### Create Login Request
```
POST {{base_url}}/auth/login
Content-Type: application/json

{
  "email": "admin@test.com",
  "password": "admin123"
}
```

#### Extract Token Automatically
1. After login request, go to **Tests** tab
2. Add script:
```javascript
if (pm.response.code === 200) {
    var jsonData = pm.response.json();
    pm.environment.set("token", pm.cookies.get("token"));
    pm.environment.set("userId", jsonData.user.userId);
}
```

#### Use Token in Requests
1. In any request, go to **Headers** tab
2. Add header:
   - Key: `Cookie`
   - Value: `token={{token}}`

### Postman Collection Template

Create these requests in order:

#### 1. Auth Endpoints
```
POST /auth/register
  → Extract token and userId

POST /auth/login
  → Login with credentials

POST /auth/logout
  → Clear session
```

#### 2. User Endpoints
```
GET /users (admin only)
  → Requires admin token

GET /users/showMe
  → Get current user profile

PATCH /users/updateUser
  → Update user info

PATCH /users/updateUserPassword
  → Change password
```

#### 3. Product Endpoints
```
GET /products
  → Browse all products

GET /products/:productId
  → Get single product

POST /products (admin only)
  → Create new product
  → Send: name, price, description, category, company, inventory

PATCH /products/:productId (admin only)
  → Update product details

DELETE /products/:productId (admin only)
  → Delete product

POST /products/uploadImage/:productId (admin only)
  → Upload product image
  → Form-data: image (file)
```

#### 4. Order Endpoints
```
GET /orders
  → Get all orders (admin only)

GET /orders/showAllMyOrders
  → Get user's orders

POST /orders
  → Create new order
  → Send: items array with product and amount, tax, shippingFee

POST /orders/calculateTotal
  → Calculate order subtotal (utility)
  → Send: items array with price and quantity

PATCH /orders/:orderId
  → Update order status

DELETE /orders/:orderId
  → Cancel order
```

#### 5. Review Endpoints
```
GET /reviews
  → Get all reviews (admin only)

POST /reviews
  → Create review
  → Send: rating, comment, product

GET /reviews/singleProductReviews/:productId
  → Get reviews for product

PATCH /reviews/:reviewId
  → Update review

DELETE /reviews/:reviewId
  → Delete review
```

### Example: Complete Workflow in Postman

#### Step 1: Register User
```
POST {{base_url}}/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@test.com",
  "password": "password123"
}
```

**Tests tab:**
```javascript
if (pm.response.code === 201) {
    pm.environment.set("token", pm.cookies.get("token"));
    console.log("User registered and token saved");
}
```

#### Step 2: Create Product (if admin)
```
POST {{base_url}}/products
Cookie: token={{token}}
Content-Type: application/json

{
  "name": "Gaming Keyboard",
  "price": 99.99,
  "description": "Mechanical RGB keyboard",
  "category": "office",
  "company": "ikea",
  "inventory": 50
}
```

**Tests tab:**
```javascript
if (pm.response.code === 201) {
    var jsonData = pm.response.json();
    pm.environment.set("productId", jsonData.product._id);
    console.log("Product created: " + jsonData.product._id);
}
```

#### Step 3: Create Order
```
POST {{base_url}}/orders
Cookie: token={{token}}
Content-Type: application/json

{
  "items": [
    {
      "product": "{{productId}}",
      "amount": 2
    }
  ],
  "tax": 10,
  "shippingFee": 5
}
```

#### Step 4: Create Review
```
POST {{base_url}}/reviews
Cookie: token={{token}}
Content-Type: application/json

{
  "rating": 5,
  "comment": "Great product!",
  "product": "{{productId}}"
}
```

---

## 🎨 Doom Emacs Guide

### Prerequisites
```bash
# Install Doom Emacs
git clone https://github.com/doomemacs/doomemacs ~/.config/emacs
~/.config/emacs/bin/doom install
```

### Install REST Client Package

#### Option 1: Using Doom Modules
Edit `~/.config/doom/init.el`:
```elisp
(:tools
 (rest +jq))  ;; REST client with jq JSON processor
```

Then:
```bash
~/.config/emacs/bin/doom sync
```

#### Option 2: Manual Package Installation
Edit `~/.config/doom/packages.el`:
```elisp
(package! restclient)
(package! company-restclient)
```

Then:
```bash
~/.config/emacs/bin/doom sync
```

### Create API Test File

Create file: `~/.config/doom/api-tests.rest`

```rest
# E-Commerce API Test File
# Doom Emacs REST Client

:base_url = http://localhost:5000/api/v1
:token = 

###
# AUTHENTICATION SECTION
###

### Register User
POST :base_url/auth/register
Content-Type: application/json

{
  "name": "john",
  "email": "john@test.com",
  "password": "password123"
}

### Store token for subsequent requests
:token = <token_from_register_response>

###
# USER MANAGEMENT SECTION
###

### Get Current User
GET :base_url/users/showMe
Cookie: token=:token

###
# PRODUCTS SECTION
###

### Browse All Products
GET :base_url/products

###
### Get Single Product
GET :base_url/products/:productId

###
### Create Product (Admin Only)
POST :base_url/products
Cookie: token=:token
Content-Type: application/json

{
  "name": "Gaming Mouse",
  "price": 49.99,
  "description": "Precision gaming mouse",
  "category": "office",
  "company": "ikea",
  "inventory": 100
}

###
### Update Product (Admin Only)
PATCH :base_url/products/:productId
Cookie: token=:token
Content-Type: application/json

{
  "name": "Professional Gaming Mouse",
  "price": 79.99
}

###
### Delete Product (Admin Only)
DELETE :base_url/products/:productId
Cookie: token=:token

###
# ORDERS SECTION
###

### Create Order
POST :base_url/orders
Cookie: token=:token
Content-Type: application/json

{
  "items": [
    {
      "product": "PRODUCT_ID_HERE",
      "amount": 2
    }
  ],
  "tax": 10,
  "shippingFee": 5
}

###
### Get My Orders
GET :base_url/orders/showAllMyOrders
Cookie: token=:token

###
# REVIEWS SECTION
###

### Create Review
POST :base_url/reviews
Cookie: token=:token
Content-Type: application/json

{
  "rating": 5,
  "comment": "Excellent product!",
  "product": "PRODUCT_ID_HERE"
}

###
### Get Reviews for Product
GET :base_url/reviews/singleProductReviews/PRODUCT_ID_HERE

###
# ADMIN SECTION
###

### Get All Users (Admin Only)
GET :base_url/users
Cookie: token=:token

###
### Get All Orders (Admin Only)
GET :base_url/orders
Cookie: token=:token
```

### Using Doom REST Client

#### Execute a Request
1. Place cursor on a request
2. Press `C-c C-c` to execute
3. Response opens in new buffer

#### Use Variables
```rest
:base = http://localhost:5000/api/v1
:email = test@example.com

POST :base/auth/login
{
  "email": ":email",
  "password": "password"
}
```

#### Extract Response Data
```rest
# After getting response with jq
GET :base/users/showMe
Cookie: token=:token

# View response as pretty JSON
# C-c C-p toggles pretty print
```

#### Common Keyboard Shortcuts
| Key | Action |
|-----|--------|
| `C-c C-c` | Execute request |
| `C-c C-p` | Pretty print JSON |
| `C-c C-y` | Copy response |
| `q` | Close response buffer |

---

## 💻 cURL Examples

### Register User
```bash
curl -X POST http://localhost:5000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "admin",
    "email": "admin@test.com",
    "password": "admin123"
  }' \
  -c cookies.txt
```

### Login
```bash
curl -X POST http://localhost:5000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@test.com",
    "password": "admin123"
  }' \
  -c cookies.txt \
  -b cookies.txt
```

### Get Current User
```bash
curl -X GET http://localhost:5000/api/v1/users/showMe \
  -H "Content-Type: application/json" \
  -b cookies.txt
```

### Create Product
```bash
curl -X POST http://localhost:5000/api/v1/products \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "name": "Desk",
    "price": 299.99,
    "description": "Professional desk",
    "category": "office",
    "company": "ikea",
    "inventory": 10
  }'
```

### Create Order
```bash
curl -X POST http://localhost:5000/api/v1/orders \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "items": [
      {
        "product": "PRODUCT_ID",
        "amount": 2
      }
    ],
    "tax": 10,
    "shippingFee": 5
  }'
```

### Create Review
```bash
curl -X POST http://localhost:5000/api/v1/reviews \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "rating": 5,
    "comment": "Great product!",
    "product": "PRODUCT_ID"
  }'
```

### Upload Product Image
```bash
curl -X POST http://localhost:5000/api/v1/products/uploadImage/PRODUCT_ID \
  -b cookies.txt \
  -F "image=@/path/to/image.jpg"
```

### Delete Product
```bash
curl -X DELETE http://localhost:5000/api/v1/products/PRODUCT_ID \
  -b cookies.txt
```

---

## 🔧 REST Client Extensions

### VS Code REST Client

#### Installation
1. Open VS Code
2. Go to Extensions (Ctrl+Shift+X)
3. Search for "REST Client"
4. Install by Huachao Mao

#### Create Test File
Create: `api-test.http`

```http
@base_url = http://localhost:5000/api/v1
@token = 

### Register User
POST {{base_url}}/auth/register
Content-Type: application/json

{
  "name": "admin",
  "email": "admin@test.com",
  "password": "admin123"
}

### Login
POST {{base_url}}/auth/login
Content-Type: application/json

{
  "email": "admin@test.com",
  "password": "admin123"
}

### Get Current User
GET {{base_url}}/users/showMe
Cookie: token={{token}}

### Create Product
POST {{base_url}}/products
Cookie: token={{token}}
Content-Type: application/json

{
  "name": "Gaming Keyboard",
  "price": 99.99,
  "description": "Mechanical keyboard",
  "category": "office",
  "company": "ikea",
  "inventory": 50
}

### Browse Products
GET {{base_url}}/products

### Create Order
POST {{base_url}}/orders
Cookie: token={{token}}
Content-Type: application/json

{
  "items": [
    {
      "product": "PRODUCT_ID",
      "amount": 2
    }
  ],
  "tax": 10,
  "shippingFee": 5
}

### Create Review
POST {{base_url}}/reviews
Cookie: token={{token}}
Content-Type: application/json

{
  "rating": 5,
  "comment": "Excellent!",
  "product": "PRODUCT_ID"
}
```

#### Using REST Client
1. Hover over request
2. Click "Send Request"
3. Response opens in side panel

---

## 🔐 Authentication Flow

### How JWT Authentication Works

#### Step 1: Register or Login
```
POST /auth/register (or /auth/login)
```

**Response includes:**
- `Set-Cookie: token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...`
- User object with name, userId, role

#### Step 2: Store Token
- **Browser/Postman:** Automatically stored in cookies
- **cURL:** Use `-b cookies.txt` to store
- **REST Client:** Set `:token` variable
- **Doom Emacs:** Set `:token` variable

#### Step 3: Use Token in Requests
Add to all authenticated requests:
```
Cookie: token=<TOKEN_VALUE>
```

#### Step 4: Token Expiration
- **Lifetime:** 1 day (from .env `JWT_LIFETIME=1d`)
- **When expired:** Get HTTP 401 Unauthorized
- **Solution:** Login again to get new token

---

## 📡 API Endpoints Reference

### Authentication
| Method | Endpoint | Auth | Purpose |
|--------|----------|------|---------|
| POST | `/auth/register` | No | Create new user |
| POST | `/auth/login` | No | Authenticate user |
| POST | `/auth/logout` | Yes | End session |

### Users
| Method | Endpoint | Auth | Role | Purpose |
|--------|----------|------|------|---------|
| GET | `/users` | Yes | Admin | List all users |
| GET | `/users/showMe` | Yes | Any | Get current user |
| GET | `/users/:id` | Yes | Admin | Get specific user |
| PATCH | `/users/updateUser` | Yes | Any | Update profile |
| PATCH | `/users/updateUserPassword` | Yes | Any | Change password |

### Products
| Method | Endpoint | Auth | Role | Purpose |
|--------|----------|------|------|---------|
| GET | `/products` | No | Any | List all products |
| GET | `/products/:id` | No | Any | Get single product |
| POST | `/products` | Yes | Admin | Create product |
| PATCH | `/products/:id` | Yes | Admin | Update product |
| DELETE | `/products/:id` | Yes | Admin | Delete product |
| POST | `/products/uploadImage/:id` | Yes | Admin | Upload image |

### Orders
| Method | Endpoint | Auth | Role | Purpose |
|--------|----------|------|------|---------|
| GET | `/orders` | Yes | Admin | List all orders |
| GET | `/orders/showAllMyOrders` | Yes | Any | Get user orders |
| POST | `/orders` | Yes | Any | Create order |
| PATCH | `/orders/:id` | Yes | Any | Update order |
| DELETE | `/orders/:id` | Yes | Any | Cancel order |

### Reviews
| Method | Endpoint | Auth | Role | Purpose |
|--------|----------|------|------|---------|
| GET | `/reviews` | Yes | Admin | List all reviews |
| POST | `/reviews` | Yes | Any | Create review |
| GET | `/reviews/singleProductReviews/:productId` | No | Any | Get product reviews |
| PATCH | `/reviews/:id` | Yes | Any | Update review |
| DELETE | `/reviews/:id` | Yes | Any | Delete review |

---

## 🚨 Common Issues

### Issue: "No token provided"
```json
{
  "msg": "No token provided"
}
```

**Solutions:**
1. Make sure you're logged in
2. Use correct cookie header format: `Cookie: token=<TOKEN>`
3. Token may be expired - login again
4. Check environment variable is set correctly

### Issue: "You do not have permission"
```json
{
  "msg": "You do not have permission to perform this action"
}
```

**Causes:**
1. Regular user trying admin action (requires admin role)
2. User trying to access another user's data
3. Wrong role for endpoint

**Solution:** Use admin account for admin-only operations

### Issue: Cookies Not Working
**In Postman:**
1. Ensure **Cookie** header is set
2. Check environment variable has token value
3. Use `{{token}}` syntax with environment variable

**In cURL:**
1. Use `-b cookies.txt` to send cookies
2. Use `-c cookies.txt` to save cookies
3. File format: `# Netscape HTTP Cookie File`

**In REST Client:**
1. Set `:token` variable with response value
2. Use `Cookie: token=:token` in headers

### Issue: "Product not found"
- Check product ID is correct (copy from create response)
- Product may have been deleted
- Verify product exists with GET `/products`

### Issue: CORS Errors
- Usually means server not running
- Check: `bash start.sh` in separate terminal
- Wait 5 seconds for server to fully start

### Issue: MongoDB Connection Error
```
Error: connect ECONNREFUSED 127.0.0.1:27017
```

**Solution:**
```bash
bash start-database.sh
bash start.sh
```

---

## 📋 Testing Workflow

### Complete Workflow in Postman/REST Client

**Step 1: Register User**
```
POST /auth/register
→ Save token to environment
```

**Step 2: Create Product (if admin)**
```
POST /products
→ Save productId to environment
```

**Step 3: Create Order**
```
POST /orders
→ Use saved productId
```

**Step 4: Create Review**
```
POST /reviews
→ Use saved productId
```

**Step 5: Get Reviews**
```
GET /reviews/singleProductReviews/{productId}
→ Verify review appears
```

**Step 6: Update User**
```
PATCH /users/updateUser
→ Modify profile
```

**Step 7: Logout**
```
POST /auth/logout
→ Token cleared
```

---

## 🎯 Recommended Tools Comparison

| Tool | Best For | Ease | Features |
|------|----------|------|----------|
| **Postman** | GUI learners | Easy | Collections, env vars, automation |
| **REST Client (VS Code)** | Developers | Easy | Lightweight, integrated |
| **Doom Emacs** | Emacs users | Medium | Powerful, customizable |
| **cURL** | Scripts/CI/CD | Medium | Simple, portable |
| **Shell Scripts** | Full testing | Easy | Automated, repeatable |

---

## 📚 Additional Resources

### In This Repository
- **Shell Scripts:** See `shell-consumer/` directory
- **API Documentation:** See `../README.md`
- **Test Scripts:** `test-all-crud.sh`, `admin-test.sh`, `quick-test.sh`

### External Resources
- [Postman Documentation](https://learning.postman.com/)
- [REST Client Extension](https://marketplace.visualstudio.com/items?itemName=humao.rest-client)
- [cURL Documentation](https://curl.se/docs/)
- [Doom Emacs](https://github.com/doomemacs/doomemacs)

---

## ✅ Getting Started

### Quick Path (5 minutes)
1. Start server: `bash start.sh`
2. Use Postman or VS Code REST Client
3. Follow "Complete Workflow" section above
4. Test all endpoints

### Learning Path (30 minutes)
1. Read this README
2. Install your preferred tool
3. Follow examples for each endpoint
4. Test all scenarios

### Automation Path (60+ minutes)
1. Create Postman collection with all requests
2. Set up environment variables
3. Add pre-request and test scripts
4. Use Postman runner for batch testing

---

**Last Updated:** 2026-12-23  
**Status:** ✅ All tools tested and verified  
**Coverage:** Complete API endpoint documentation
