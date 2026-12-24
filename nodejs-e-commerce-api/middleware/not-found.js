/**
 * Not Found Middleware
 * 
 * Catches all requests to undefined routes.
 * Returns 404 error response.
 * Should be registered after all other routes.
 * 
 * @module middleware/not-found
 */

/**
 * Not Found Route Handler
 * 
 * Responds with 404 status when no route matches the request.
 * This middleware should be the second-to-last in the middleware chain,
 * before the error handler middleware.
 * 
 * @middleware
 * @param {Object} req - Express request object
 * @param {String} req.originalUrl - The originally requested URL
 * @param {Object} res - Express response object
 * @returns {String} 404 error message
 * 
 * @example
 * // In app.js, register after all routes:
 * app.use(notFoundMiddleware);
 * app.use(errorHandlerMiddleware);
 */
const notFound = (req, res) => res.status(404).send('Route does not exist')

module.exports = notFound
