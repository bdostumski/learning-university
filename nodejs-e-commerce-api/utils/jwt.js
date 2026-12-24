/**
 * JWT Utility Functions
 * 
 * Handles creation, verification, and storage of JSON Web Tokens (JWT).
 * Used for user authentication and session management.
 * 
 * @module utils/jwt
 * @requires jsonwebtoken
 * @requires dotenv
 */

require('dotenv').config();
const jwt = require('jsonwebtoken');

/**
 * Create JWT Token
 * 
 * Creates a signed JWT token with user payload.
 * Token expires based on JWT_LIFETIME environment variable.
 * 
 * @function createJWT
 * @param {Object} options - Function options
 * @param {Object} options.payload - User data to encode in token (name, userId, role)
 * @returns {String} Signed JWT token
 * 
 * @example
 * const token = createJWT({ payload: { userId: '123', name: 'John', role: 'user' } });
 */
const createJWT = ({ payload }) => {
  const token = jwt.sign(payload, process.env.JWT_SECRET,
    { expiresIn: process.env.JWT_LIFETIME }
  );

  return token;
}

/**
 * Verify JWT Token
 * 
 * Verifies JWT signature and expiration.
 * Returns decoded token payload if valid.
 * Throws error if token is invalid or expired.
 * 
 * @function isTokenValid
 * @param {Object} options - Function options
 * @param {String} options.token - JWT token to verify
 * @returns {Object} Decoded token payload (name, userId, role)
 * @throws {Error} If token is invalid or expired
 * 
 * @example
 * try {
 *   const payload = isTokenValid({ token: 'eyJhbGc...' });
 *   console.log(payload.userId);
 * } catch (error) {
 *   console.log('Invalid token');
 * }
 */
const isTokenValid = ({ token }) => {
  return jwt.verify(token, process.env.JWT_SECRET);
}

/**
 * Attach JWT to Response Cookies
 * 
 * Creates JWT token and sets it as an HTTP-only signed cookie.
 * Cookie expires in 1 day.
 * Secure flag enabled in production mode.
 * 
 * @function attachCookiesToResponse
 * @param {Object} options - Function options
 * @param {Object} options.res - Express response object
 * @param {Object} options.user - User data (name, userId, role)
 * 
 * @example
 * attachCookiesToResponse({ res, user: { name: 'John', userId: '123', role: 'user' } });
 */
const attachCookiesToResponse = ({ res, user }) => {
  const token = createJWT({ payload: user });
  const oneDay = 1000 * 60 * 60 * 24;

  res.cookie('token', token, {
    httpOnly: true,
    expires: new Date(Date.now() + oneDay),
    secure: process.env.NODE_ENV === 'production',
    signed: true
  });
}

module.exports = {
  createJWT,
  isTokenValid,
  attachCookiesToResponse
}
