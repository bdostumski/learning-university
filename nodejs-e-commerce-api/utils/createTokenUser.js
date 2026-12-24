/**
 * Create Token User Utility
 * 
 * Extracts essential user information for JWT token payload.
 * Removes sensitive data like password before token creation.
 * 
 * @module utils/createTokenUser
 */

/**
 * Extract User Data for Token
 * 
 * Extracts only necessary user fields for JWT payload.
 * Excludes password and other sensitive information.
 * 
 * @function createTokenUser
 * @param {Object} options - Function options
 * @param {Object} options.user - User document from database
 * @param {String} options.user.name - User's name
 * @param {ObjectId} options.user._id - User's MongoDB ID
 * @param {String} options.user.role - User's role (admin or user)
 * @returns {Object} Token user object with userId, name, and role
 * 
 * @example
 * const user = await User.findOne({ email });
 * const tokenUser = createTokenUser({ user });
 * // Returns: { name: 'John', userId: '...', role: 'user' }
 */
const createTokenUser = ({ user }) => {
 return { name: user.name, userId: user._id, role: user.role };
}

module.exports = {
  createTokenUser
}
