/**
 * E-COMMERCE API - MAIN APPLICATION FILE
 * 
 * This file sets up the Express.js application with all security middleware,
 * routes, and error handling. Each package imported serves a specific purpose.
 * See DEPENDENCIES.md for detailed explanation of each dependency.
 */

// ============================================================================
// ENVIRONMENT & CONFIGURATION
// ============================================================================

// dotenv: Load environment variables from .env file into process.env
// Variables: MONGO_URI, JWT_SECRET, JWT_LIFETIME, NODE_ENV, APP_PORT
require('dotenv').config();

// express-async-errors: Catch errors in async route handlers automatically
// No need for try-catch in every controller function
require('express-async-errors');

// ============================================================================
// EXPRESS & CORE FRAMEWORK
// ============================================================================

// express: Web framework for HTTP routing and middleware
const express = require('express');
const app = express();
const port = process.env.APP_PORT || 3000;

// ============================================================================
// LOGGING & MONITORING
// ============================================================================

// morgan: HTTP request logger
// Logs: method, path, status code, response time
// Format: 'tiny' shows minimal info (can use 'combined' for full details)
const morgan = require('morgan');

// ============================================================================
// COOKIES & HEADERS
// ============================================================================

// cookie-parser: Parse cookies from request headers
// Used for: Extracting JWT tokens from signed cookies
// Signed with: JWT_SECRET to prevent cookie tampering
const cookieParser = require('cookie-parser');

// express-fileupload: Handle file uploads in multipart/form-data
// Used for: Product image uploads
const fileUpload = require('express-fileupload');

// ============================================================================
// SECURITY MIDDLEWARE
// ============================================================================

// helmet: Set HTTP security headers
// Protects against: Clickjacking, XSS, MIME type sniffing, etc.
// Headers set: Content-Security-Policy, X-Frame-Options, X-XSS-Protection
const helmet = require('helmet');

// cors: Cross-Origin Resource Sharing
// Allows: Frontend on different domain to call this API
// Security: Can restrict to specific origins in production
const cors = require('cors');

// express-mongo-sanitize: Prevent NoSQL injection attacks
// Removes: Dollar signs and dots from input (e.g., {"$ne": null})
// Applied to: req.body, req.query, req.params
const mongoSanitize = require('express-mongo-sanitize');

// xss-clean: Prevent Cross-Site Scripting (XSS) attacks
// Removes: Dangerous HTML tags and JavaScript from user input
// Applied to: req.body, req.query, req.params
const xss = require('xss-clean');

// express-rate-limit: Rate limiting middleware
// Prevents: Brute force attacks, DDoS, resource exhaustion
// Config: 60 requests per 15-minute window per IP address
const rateLimiter = require('express-rate-limit');

// ============================================================================
// DATABASE CONNECTION
// ============================================================================

// mongoose: MongoDB object mapping and schema validation
// Used for: Connect to MongoDB, define data models, perform queries
// See: database/connect.js for connection logic
const connectDB = require('./database/connect');

// ============================================================================
// ROUTES
// ============================================================================

// Import all route handlers
// Each routes file defines endpoints and middleware for that resource
const authRouter = require('./routes/authRoute');     // /auth endpoints
const userRouter = require('./routes/userRoute');     // /users endpoints
const productRouter = require('./routes/productRoute'); // /products endpoints
const reviewRouter = require('./routes/reviewRoute');   // /reviews endpoints
const orderRouter = require('./routes/orderRoute');     // /orders endpoints

// ============================================================================
// SWAGGER DOCUMENTATION
// ============================================================================

// swagger-ui-express: Serve interactive API documentation
// Displays: Swagger UI for exploring and testing API endpoints
// Access: http://localhost:3000/api-docs
const swaggerUI = require('swagger-ui-express');
const swaggerSpec = require('./swagger');

// ============================================================================
// ERROR HANDLING
// ============================================================================

// notFoundMiddleware: Handle 404 errors (route not found)
// Used as: Second-to-last middleware before error handler
const notFoundMiddleware = require('./middleware/not-found');

// errorHandlerMiddleware: Centralized error handler
// Used as: Last middleware to catch all errors
// Formats: Errors into consistent JSON response with status codes
const errorHandlerMiddleware = require('./middleware/error-handler');

// ============================================================================
// MIDDLEWARE CONFIGURATION
// ============================================================================

// Trust proxy for rate limiting and secure cookies
// Important: When app is behind reverse proxy (Heroku, AWS, etc.)
app.set('trust proxy', 1);

// RATE LIMITING
// Prevent brute force and DDoS attacks
// Config: 60 requests per 15-minute window per IP
if (process.env.NODE_ENV === 'production') {
  app.use(rateLimiter({
    windowMs: 15 * 60 * 1000,
    max: 100,
  }));
}

// SECURITY HEADERS (helmet)
// Sets: Content-Security-Policy, X-Frame-Options, etc.
app.use(helmet());

// CORS (Cross-Origin Resource Sharing)
// Allows: Requests from frontend on different domain
app.use(cors());

// XSS PROTECTION
// Removes: Dangerous HTML/JavaScript from user input
app.use(xss());

// NOSQL INJECTION PROTECTION
// Removes: Dollar signs and dots from input
app.use(mongoSanitize());

// REQUEST LOGGING
// Logs: HTTP method, path, status code, response time
// Format: 'tiny' for minimal output
app.use(morgan('tiny'));

// BODY PARSING
// Parses: JSON request bodies into req.body object
app.use(express.json());

// COOKIE PARSING
// Parses: Cookies from request headers
// Signed with: JWT_SECRET to prevent tampering
app.use(cookieParser(process.env.JWT_SECRET));

// STATIC FILES
// Serves: Static files from /public directory (CSS, images, etc.)
app.use(express.static('./public'));

// FILE UPLOADS
// Enables: Multipart/form-data file upload handling
app.use(fileUpload());

// ============================================================================
// ROUTES
// ============================================================================

// Root endpoint - API health check
app.get('/', (req, res) => {
  res.send('e-commerce api');
});

// SWAGGER DOCUMENTATION
// Interactive API documentation - available at /api-docs
app.use('/api-docs', swaggerUI.serve, swaggerUI.setup(swaggerSpec));

// Test endpoint - View signed cookies
// Displays: Parsed and verified cookies from request
app.get('/api/v1', (req, res) => {
  res.send(req.signedCookies);
});

// AUTHENTICATION ROUTES
// Endpoints: POST /register, POST /login, GET /logout
app.use('/api/v1/auth', authRouter);

// USER ROUTES
// Endpoints: GET /users, POST /users, etc.
// All require authentication
app.use('/api/v1/users', userRouter);

// PRODUCT ROUTES
// Endpoints: GET (public), POST/PATCH/DELETE (admin only)
app.use('/api/v1/products', productRouter);

// REVIEW ROUTES
// Endpoints: GET (public), POST/PATCH/DELETE (authenticated)
app.use('/api/v1/reviews', reviewRouter);

// ORDER ROUTES
// Endpoints: GET/POST/PATCH (authenticated)
app.use('/api/v1/orders', orderRouter);

// ============================================================================
// ERROR HANDLING
// ============================================================================

// 404 Handler - Catches undefined routes
// Must be before error handler middleware
app.use(notFoundMiddleware);

// Error Handler - Catches all errors
// Must be last middleware to catch everything
// Formats: Errors into consistent JSON response
app.use(errorHandlerMiddleware);

// ============================================================================
// SERVER STARTUP
// ============================================================================

// Start server and connect to database
const start = async () => {
  try {
    // Connect to MongoDB
    // URI from: process.env.MONGO_URI
    // Uses: Mongoose for connection management
    await connectDB(process.env.MONGO_URI);
    
    // Start Express server
    // Port from: process.env.APP_PORT (default: 3000)
    // Listen: On all network interfaces
    app.listen(port, () => {
      console.log(`Server is running on port ${port}`);
    });
  } catch (error) {
    // Log connection errors
    // DB connection failed or port already in use
    console.log(error);
  }
};

// Execute startup function
start();
