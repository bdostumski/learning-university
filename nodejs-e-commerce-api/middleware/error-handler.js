/**
 * Error Handler Middleware
 * 
 * Centralized error handling for the application.
 * - Catches all errors passed to next()
 * - Converts MongoDB errors to HTTP responses
 * - Formats error messages for clients
 * - Sets appropriate HTTP status codes
 * 
 * @module middleware/error-handler
 * @requires http-status-codes
 */

const { StatusCodes } = require('http-status-codes');

/**
 * Error Handler Middleware
 * 
 * Processes errors and returns formatted JSON responses.
 * Handles specific MongoDB and validation error types:
 * - ValidationError: Returns 400 with field error messages
 * - Duplicate Key Error (11000): Returns 400 with duplicate field message
 * - CastError: Returns 404 when invalid ID format used
 * - Custom Errors: Returns configured statusCode and message
 * 
 * Note: Must be the last middleware to catch all errors.
 * Must have all 4 parameters (err, req, res, next) even if not used.
 * 
 * @middleware
 * @param {Error} err - Error object
 * @param {Object} req - Express request object
 * @param {Object} res - Express response object
 * @param {Function} next - Express next middleware function
 * @returns {Object} JSON error response with status code and message
 * 
 * @example
 * // In app.js, register as last middleware:
 * app.use(errorHandlerMiddleware);
 */
const errorHandlerMiddleware = (err, req, res, next) => {
  let customError = {
    // set default
    statusCode: err.statusCode || StatusCodes.INTERNAL_SERVER_ERROR,
    msg: err.message || 'Something went wrong try again later',
  };
  if (err.name === 'ValidationError') {
    customError.msg = Object.values(err.errors)
      .map((item) => item.message)
      .join(',');
    customError.statusCode = 400;
  }
  if (err.code && err.code === 11000) {
    customError.msg = `Duplicate value entered for ${Object.keys(
      err.keyValue
    )} field, please choose another value`;
    customError.statusCode = 400;
  }
  if (err.name === 'CastError') {
    customError.msg = `No item found with id : ${err.value}`;
    customError.statusCode = 404;
  }

  return res.status(customError.statusCode).json({ msg: customError.msg });
};

module.exports = errorHandlerMiddleware;
