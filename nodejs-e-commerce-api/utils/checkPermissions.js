/**
 * Check Permissions Utility
 * 
 * Verifies user has permission to access a resource.
 * - Admins have access to all resources
 * - Regular users can only access their own resources
 * 
 * @module utils/checkPermissions
 * @requires ../errors
 */

const CustomError = require('../errors');

/**
 * Check Resource Permissions
 * 
 * Validates if user has permission to access/modify a resource.
 * Throws UnauthorizedError if user lacks permission.
 * 
 * @function checkPermissions
 * @param {Object} requestUser - Authenticated user from request
 * @param {String} requestUser.role - User role ('admin' or 'user')
 * @param {String} requestUser.userId - User's unique ID
 * @param {String} resourceId - ID of resource to access (usually product/order/review owner)
 * @throws {UnauthorizedError} If user is not admin and doesn't own the resource
 * 
 * @example
 * // Allow admin to access any resource
 * checkPermissions({ role: 'admin', userId: '123' }, '456'); // passes
 * 
 * // Allow user to access their own resource
 * checkPermissions({ role: 'user', userId: '123' }, '123'); // passes
 * 
 * // Deny user to access others' resource
 * checkPermissions({ role: 'user', userId: '123' }, '456'); // throws error
 */
const checkPermissions = (requestUser, resourceId) => {
  if (requestUser.role === 'admin')
    return;

  if (requestUser.userId === resourceId.toString())
    return;
  throw new CustomError.UnauthorizedError('You do not have permission to access this resource');
}

module.exports = checkPermissions;
