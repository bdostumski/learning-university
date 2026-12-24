/**
 * Authentication Middleware
 * 
 * Handles user authentication and role-based authorization.
 * - Verifies JWT tokens from headers or cookies
 * - Attaches authenticated user info to request
 * - Validates user roles for protected routes
 * 
 * @module middleware/full-auth
 * @requires ../errors
 * @requires ../utils/jwt
 */

const CustomError = require('../errors');
const { isTokenValid } = require('../utils/jwt');

/**
 * Authenticate User Middleware
 * 
 * Verifies JWT token and attaches user data to request.
 * Checks for token in:
 * 1. Authorization header (Bearer <token>)
 * 2. Signed cookies
 * 
 * @middleware
 * @async
 * @param {Object} req - Express request object
 * @param {Object} req.headers - Request headers
 * @param {String} req.headers.authorization - Bearer token (optional)
 * @param {Object} req.cookies - Request cookies
 * @param {String} req.cookies.token - JWT token from cookie (optional)
 * @param {Object} res - Express response object
 * @param {Function} next - Express next middleware function
 * @throws {UnauthenticatedError} If no token or invalid token provided
 * 
 * @example
 * // Protect a route
 * router.get('/profile', authenticateUser, (req, res) => {
 *   console.log(req.user); // { userId: '...', role: 'user' }
 * });
 */
const authenticateUser = async (req, res, next) => {
  let token;
  // check header
  const authHeader = req.headers.authorization;
  if (authHeader && authHeader.startsWith('Bearer')) {
    token = authHeader.split(' ')[1];
  }
  // check cookies
  else if (req.cookies.token) {
    token = req.cookies.token;
  }

  if (!token) {
    throw new CustomError.UnauthenticatedError('Authentication invalid');
  }
  try {
    const payload = isTokenValid(token);

    // Attach the user and his permissions to the req object
    req.user = {
      userId: payload.user.userId,
      role: payload.user.role,
    };

    next();
  } catch (error) {
    throw new CustomError.UnauthenticatedError('Authentication invalid');
  }
};

/**
 * Authorize User Roles Middleware
 * 
 * Checks if authenticated user has one of the required roles.
 * Returns 403 Unauthorized if user role not permitted.
 * Must be used after authenticateUser middleware.
 * 
 * @middleware
 * @param {...String} roles - Permitted roles (e.g., 'admin', 'user')
 * @returns {Function} Express middleware function
 * @throws {UnauthorizedError} If user role not in permitted roles list
 * 
 * @example
 * // Allow only admins
 * router.delete('/products/:id', 
 *   authenticateUser, 
 *   authorizeRoles('admin'), 
 *   deleteProduct
 * );
 * 
 * // Allow admin or moderator
 * router.patch('/products/:id',
 *   authenticateUser,
 *   authorizeRoles('admin', 'moderator'),
 *   updateProduct
 * );
 */
const authorizeRoles = (...roles) => {
  return (req, res, next) => {
    if (!roles.includes(req.user.role)) {
      throw new CustomError.UnauthorizedError(
        'Unauthorized to access this route'
      );
    }
    next();
  };
};

module.exports = { authenticateUser, authorizeRoles };
