# 🛒 E-Commerce API - Complete Documentation

A fully-featured REST API for an e-commerce platform built with Node.js, Express, and MongoDB.

**Table of Contents:**
1. [Quick Start](#-quick-start)
2. [Features](#-features)
3. [Architecture](#-architecture)
4. [Installation](#-installation--setup)
5. [Environment Variables](#-environment-variables)
6. [Database Models](#-database-models)
7. [API Endpoints](#-api-endpoints)
8. [Authentication & Authorization](#-authentication--authorization)
9. [Error Handling](#-error-handling)
10. [Security](#-security-features)
11. [Project Structure](#-project-structure)
12. [Code Examples](#-code-examples)
13. [Troubleshooting](#-troubleshooting)

---

## 🚀 Quick Start

```bash
# 1. Install dependencies
npm install

# 2. Start MongoDB (Docker)
cd docker && docker-compose up -d

# 3. Configure .env file
# Copy and update with your settings

# 4. Start application
npm run dev    # Development with hot-reload
npm start      # Production mode
```

**Server runs on:** `http://localhost:5000`

---

## ✨ Features

- 👤 User registration, login, and profile management
- 🔐 JWT authentication with HTTP-only cookies
- 🛡️ Role-based access control (Admin & User)
- 📦 Complete product catalog management
- ⭐ Product reviews and automatic rating calculation
- 🛒 Shopping orders and order tracking
- 🔒 Password hashing with bcryptjs
- 🚫 Rate limiting and NoSQL injection prevention
- 📝 Comprehensive JSDoc code documentation
- 🔧 Centralized error handling

---

## 🏗️ Architecture

### Request Flow
```
Request → Routes → Middleware (Auth/Check) → Controllers → Models → Database
                                                    ↓
                                            Error Handler ← Response
```

### Directory Structure
```
controllers/     # Business logic (register, login, createProduct, etc.)
models/          # Database schemas (User, Product, Review, Order)
routes/          # API endpoints
middleware/      # Authentication, error handling, 404
utils/           # JWT, permissions, helper functions
errors/          # Custom error classes
database/        # MongoDB connection
```

---

## 📦 Installation & Setup

### Prerequisites
- Node.js v18+ 
- npm or yarn
- MongoDB (Docker or local)
- Postman (optional)

### Step 1: Clone & Install
```bash
git clone <repository-url>
cd nodejs-e-commerce-api
npm install
```

### Step 2: Environment Setup
Create `.env` file:
```env
# Database
MONGO_INITDB_ROOT_USERNAME=root
MONGO_INITDB_ROOT_PASSWORD=password
MONGO_URI=mongodb://root:password@localhost:27017/e-commerce?authSource=admin&retryWrites=true&w=majority

# JWT Configuration
JWT_SECRET=your-secret-key-here
JWT_LIFETIME=1d

# Application
NODE_ENV=development
APP_PORT=5000
```

### Step 3: Start MongoDB
```bash
# Option A: Docker
cd docker
docker-compose up -d

# Option B: Local MongoDB
mongod
```

### Step 4: Run Application
```bash
npm run dev    # Development
npm start      # Production
```

---

## ⚙️ Environment Variables

| Variable | Purpose | Example |
|----------|---------|---------|
| `MONGO_URI` | MongoDB connection | `mongodb://user:pass@host/db` |
| `JWT_SECRET` | Token signing key | `mysecretkey123` |
| `JWT_LIFETIME` | Token expiration | `1d`, `24h`, `1800s` |
| `NODE_ENV` | Environment | `development`, `production` |
| `APP_PORT` | Server port | `5000` |

---

## 📊 Database Models

### User Model
```javascript
// Model: models/User.js
{
  name: String (3-50 chars),
  email: String (unique, valid email),
  password: String (hashed, min 6),
  role: 'admin' | 'user',
  createdAt: Date,
  updatedAt: Date
}
```

**Methods:**
- `comparePassword(password)` - Compare password during login
- Pre-save hook: Auto-hashes password with bcryptjs

### Product Model
```javascript
// Model: models/Product.js
{
  name: String (required),
  price: Number (required),
  description: String (max 1000),
  image: String (default: '/uploads/example.jpg'),
  category: 'office' | 'kitchen' | 'bedroom',
  company: 'ikea' | 'liddy' | 'marcos',
  colors: [String],
  featured: Boolean (default: false),
  freeShipping: Boolean (default: false),
  inventory: Number (default: 15),
  averageRating: Number (auto-calculated),
  numOfReviews: Number (auto-calculated),
  user: ObjectId (ref: User),
  reviews: [Review] (virtual)
}
```

### Review Model
```javascript
// Model: models/Review.js
{
  rating: Number (1-5, required),
  title: String (required),
  comment: String (required),
  user: ObjectId (ref: User),
  product: ObjectId (ref: Product),
  createdAt: Date,
  updatedAt: Date
}
```

**Features:**
- Unique index: One review per user per product
- Auto-calculates product average rating
- Prevents duplicate reviews

### Order Model
```javascript
// Model: models/Order.js
{
  tax: Number,
  shippingFee: Number,
  subtotal: Number,
  total: Number,
  orderItems: [{
    name: String,
    image: String,
    price: Number,
    amount: Number,
    product: ObjectId
  }],
  status: 'pending' | 'failed' | 'paid' | 'delivered' | 'canceled',
  user: ObjectId (ref: User),
  clientSecret: String,
  paymentIntentId: String
}
```

---

## 🔌 API Endpoints

**Base URL:** `http://localhost:5000/api/v1`

### Auth Endpoints

#### Register User
```
POST /auth/register
Content-Type: application/json

Request:
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "Password123"
}

Response (201):
{
  "tokenUser": {
    "name": "John Doe",
    "userId": "507f1f77bcf86cd799439011",
    "role": "user"
  }
}
```

#### Login
```
POST /auth/login
Content-Type: application/json

Request:
{
  "email": "john@example.com",
  "password": "Password123"
}

Response (200):
{
  "user": {
    "name": "John Doe",
    "userId": "507f1f77bcf86cd799439011",
    "role": "user"
  }
}
```

#### Logout
```
GET /auth/logout

Response (200):
{
  "msg": "User logged out!"
}
```

### User Endpoints

```
GET    /users                   # Get all users (admin)
GET    /users/:id               # Get single user
GET    /users/showMe            # Get current user (authenticated)
PATCH  /users/updateUser        # Update user info (authenticated)
PATCH  /users/updateUserPassword # Change password (authenticated)
```

### Product Endpoints

```
GET    /products                # Get all products (public)
GET    /products/:id            # Get single product (public)
POST   /products                # Create product (admin)
PATCH  /products/:id            # Update product (admin)
DELETE /products/:id            # Delete product (admin)
POST   /products/uploadImage    # Upload image (admin)
```

### Review Endpoints

```
GET    /reviews                 # Get all reviews (public)
GET    /reviews/:id             # Get single review (public)
POST   /reviews                 # Create review (authenticated)
PATCH  /reviews/:id             # Update review (own only)
DELETE /reviews/:id             # Delete review (own only)
```

### Order Endpoints

```
GET    /orders                  # Get all orders (admin)
GET    /orders/:id              # Get single order
GET    /orders/showAllMyOrders  # Get user's orders (authenticated)
POST   /orders                  # Create order (authenticated)
PATCH  /orders/:id              # Update order (authenticated)
POST   /orders/calculateTotal   # Calculate order subtotal (public)
```

---

## 🔐 Authentication & Authorization

### JWT Authentication Flow

```
1. User registers/logs in
   ↓
2. Server creates JWT token
   ↓
3. Token sent as HTTP-only signed cookie
   ↓
4. Client includes token in requests
   ↓
5. Server verifies token
   ↓
6. If valid → Attach user to request → Process
   If invalid → Return 401 Unauthorized
```

### Token Structure
```javascript
{
  name: "John Doe",
  userId: "507f1f77bcf86cd799439011",
  role: "user",
  iat: 1703078400,  // Issued at
  exp: 1703164800   // Expires at
}
```

### User Roles & Permissions

**Admin Role:**
- Create, update, delete products
- View all users
- View all orders
- Delete any review

**User Role:**
- View all products
- Create, update, delete own reviews
- Create orders
- View own orders
- Update own profile

### Protecting Routes

```javascript
// Controller example
router.delete('/:id', 
  authenticateUser,              // Verify user logged in
  authorizePermissions('admin'), // Verify user is admin
  deleteProduct                  // Execute
);
```

---

## ⚠️ Error Handling

### Error Response Format
```json
{
  "msg": "Error message describing what went wrong"
}
```

### HTTP Status Codes

| Code | Meaning | Example |
|------|---------|---------|
| 200 | OK | GET user data |
| 201 | Created | POST new product |
| 400 | Bad Request | Missing field |
| 401 | Unauthorized | Invalid token |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Invalid ID |
| 500 | Server Error | Unexpected error |

### Common Errors

```json
// 400 Bad Request
{ "msg": "Please provide email and password" }

// 401 Unauthorized
{ "msg": "Invalid credentials" }

// 403 Forbidden
{ "msg": "You do not have permission to access this resource" }

// 404 Not Found
{ "msg": "No item found with id: 507f1f77bcf86cd799439011" }
```

### Error Handler Middleware
- Catches all errors automatically
- Formats responses consistently
- Handles MongoDB errors specially:
  - Validation errors → 400
  - Duplicate keys → 400
  - Invalid IDs → 404

---

## 🔒 Security Features

### Password Security
- Bcryptjs hashing (10 salt rounds)
- Automatic pre-save hashing
- Constant-time comparison during login

### JWT Security
- HS256 (HMAC SHA-256) signing
- 1-day token lifetime
- HTTP-only cookies (XSS protection)
- Signed cookies (tampering prevention)
- Secure flag in production

### Input Protection
- express-mongo-sanitize (NoSQL injection)
- xss-clean (XSS attacks)
- helmet (HTTP headers)
- express-rate-limit (brute force, 60/15min)
- validator (email validation)

### Additional Security
- CORS enabled
- Unique email enforcement
- Permission validation
- Role-based access control
- Error messages don't leak info

### Production Checklist
```
✅ Use strong JWT_SECRET
✅ Enable HTTPS only (secure: true)
✅ Set NODE_ENV=production
✅ Use CORS whitelist
✅ Monitor logs
✅ Keep dependencies updated
✅ Implement rate limiting
✅ Use strong database passwords
```

---

## 📁 Project Structure

```
nodejs-e-commerce-api/
├── controllers/
│   ├── authController.js       # Register, login, logout
│   ├── userController.js       # User CRUD
│   ├── productController.js    # Product management
│   ├── reviewController.js     # Review management
│   └── orderController.js      # Order management
│
├── models/
│   ├── User.js                 # User schema
│   ├── Product.js              # Product schema
│   ├── Review.js               # Review schema
│   └── Order.js                # Order schema
│
├── routes/
│   ├── authRoute.js
│   ├── userRoute.js
│   ├── productRoute.js
│   ├── reviewRoute.js
│   └── orderRoute.js
│
├── middleware/
│   ├── full-auth.js            # Authentication & authorization
│   ├── error-handler.js        # Error handling
│   └── not-found.js            # 404 handler
│
├── utils/
│   ├── jwt.js                  # Token management
│   ├── checkPermissions.js     # Permission validation
│   ├── createTokenUser.js      # Token data extraction
│   └── index.js
│
├── errors/
│   ├── custom-api.js
│   ├── bad-request.js
│   ├── unauthenticated.js
│   ├── unauthorized.js
│   ├── not-found.js
│   └── index.js
│
├── database/
│   └── connect.js              # MongoDB connection
│
├── docker/
│   └── docker-compose.yml      # MongoDB + Express
│
├── public/                      # Static files
├── mock-data/                   # Sample data
├── app.js                       # Express setup
├── package.json
├── .env                         # Environment variables
└── README.md                    # This file
```

---

## 💡 Code Examples

### Example 1: Creating a Product (Admin Only)

```javascript
// Controller: controllers/productController.js
const createProduct = async (req, res) => {
  // User is authenticated (middleware attached user to req)
  // User is verified as admin (middleware checked)
  
  req.body.user = req.user.userId;
  const product = await Product.create(req.body);
  
  res.status(StatusCodes.CREATED).json({ product });
}

// Route: routes/productRoute.js
router.post('/', 
  authenticateUser,              // Verify user logged in
  authorizePermissions('admin'), // Verify admin role
  createProduct
);
```

### Example 2: Login Flow

```bash
# Request
curl -X POST http://localhost:5000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"Pass123"}'

# Response (200)
{
  "user": {
    "name": "John Doe",
    "userId": "507f1f77bcf86cd799439011",
    "role": "user"
  }
}

# Cookie automatically set:
# token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9... (signed)
```

### Example 3: Protected Route Request

```bash
# Access protected route with cookie
curl -X GET http://localhost:5000/api/v1/users/showMe \
  -b 'token=eyJhbGc...'

# Middleware flow:
# 1. Extract token from cookie
# 2. Verify with JWT_SECRET
# 3. Extract user data from payload
# 4. Attach to req.user
# 5. Pass to controller
```

### Example 4: Error Handling

```javascript
// Controller throws error
const getProduct = async (req, res) => {
  const product = await Product.findById(req.params.id);
  
  if (!product) {
    throw new CustomError.NotFoundError('Product not found');
  }
  
  res.status(StatusCodes.OK).json({ product });
}

// Error handler catches it and returns:
// Status: 404
// Body: { "msg": "Product not found" }
```

---

## 🧪 Testing

### Using Postman

1. Import `e-commerce.postman_collection.json`
2. Set environment variables (baseUrl, token)
3. Run requests in order:
   - Register → Login → Make requests

### Using curl

```bash
# Register
curl -X POST http://localhost:5000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@test.com","password":"Pass123"}' \
  -c cookies.txt

# Login
curl -X POST http://localhost:5000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@test.com","password":"Pass123"}' \
  -c cookies.txt

# Get current user (using saved cookies)
curl -X GET http://localhost:5000/api/v1/users/showMe \
  -b cookies.txt
```

### Using Node.js (fetch)

```javascript
// Register
const response = await fetch('http://localhost:5000/api/v1/auth/register', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'John',
    email: 'john@test.com',
    password: 'Pass123'
  }),
  credentials: 'include' // Include cookies
});

const data = await response.json();
console.log(data.tokenUser);
```

---

## 🐛 Troubleshooting

### "Cannot connect to MongoDB"
```bash
# Check MongoDB is running
docker ps | grep mongo

# Or start it
cd docker && docker-compose up -d

# Verify connection string in .env
MONGO_URI=mongodb://root:password@localhost:27017/e-commerce?authSource=admin
```

### "Port 5000 already in use"
```bash
# Find process using port
lsof -i :5000

# Kill the process
kill -9 <PID>
```

### "JWT_SECRET not found"
```bash
# Verify .env exists and has:
JWT_SECRET=your-secret-key
JWT_LIFETIME=1d
```

### "Email already exists"
```bash
# Use different email or delete from MongoDB
# Access MongoDB
mongosh "mongodb://root:password@localhost:27017/e-commerce?authSource=admin"

# Delete user
db.users.deleteOne({ email: "john@test.com" })
```

### "Cannot read properties of undefined"
```bash
# Usually database connection issue
# 1. Check MongoDB is running
# 2. Verify MONGO_URI in .env
# 3. Check connection string format
# 4. Restart both MongoDB and app
```

### "Invalid credentials"
```bash
# Check email and password spelling
# Case-sensitive
# Try registering new user
```

---

## 📝 npm Scripts

```json
{
  "start": "node app.js",           // Production
  "dev": "nodemon app.js"           // Development with auto-reload
}
```

---

## 🔄 Development Workflow

```
1. Create feature branch
   git checkout -b feature/new-feature

2. Make changes
   git add .
   git commit -m "feat: add new feature"

3. Test with Postman/curl
   npm run dev
   curl http://localhost:5000/...

4. Push and create PR
   git push origin feature/new-feature
```

---

## ✅ Code Style Guidelines

### JSDoc Comments
```javascript
/**
 * Function description
 * 
 * @param {Type} paramName - Parameter description
 * @returns {Type} - Return description
 * @throws {ErrorType} - Errors thrown
 * @example
 * functionName(arg);
 */
```

### Naming Conventions
- `camelCase` for variables and functions
- `PascalCase` for models and classes
- `UPPER_CASE` for constants

### Error Handling
```javascript
// Always use try-catch with async
try {
  const data = await Model.findById(id);
} catch (error) {
  throw new CustomError.BadRequestError('Error message');
}
```

---

## 📞 Support & Help

### Documentation Included
- JSDoc comments in every file
- Request/response examples for all endpoints
- Error scenarios documented
- Code examples throughout

### Quick Links
- Express.js: https://expressjs.com/
- MongoDB: https://docs.mongodb.com/
- Mongoose: https://mongoosejs.com/
- JWT: https://jwt.io/

---

## 📊 Technology Stack

| Technology | Version | Purpose |
|-----------|---------|---------|
| Node.js | v26.15.0 | Runtime |
| Express | v4.17.1 | Web framework |
| MongoDB | v6.0+ | Database |
| Mongoose | v9.13.6 | ODM |
| bcryptjs | v2.4.3 | Password hashing |
| jsonwebtoken | v9.0.3 | JWT tokens |
| helmet | Latest | Security headers |
| cors | v2.8.5 | CORS |
| morgan | v1.10.0 | Logging |
| dotenv | v10.0.0 | Env variables |

---

## 📄 License

ISC License

---

## 🎉 Summary

This is a complete, production-ready e-commerce API with:

✅ User authentication & authorization  
✅ Product management  
✅ Reviews & ratings  
✅ Order management  
✅ Security best practices  
✅ Error handling  
✅ Comprehensive documentation  
✅ Fully commented code  

**Start using the API:**

1. `npm install`
2. `cd docker && docker-compose up -d`
3. `npm run dev`
4. Test with Postman/curl

**Happy coding! 🚀**
