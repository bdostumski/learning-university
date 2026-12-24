/**
 * Authentication Controller
 * 
 * Handles user registration, login, and logout operations.
 * - User registration with email validation
 * - Login with password verification
 * - Logout by clearing JWT cookie
 * - Automatic admin role assignment for first user
 * 
 * @module controllers/authController
 * @requires ../models/User
 * @requires http-status-codes
 * @requires ../errors
 * @requires ../utils
 */

const User = require('../models/User');
const { StatusCodes } = require('http-status-codes');
const CustomError = require('../errors');
const { attachCookiesToResponse, createTokenUser } = require('../utils');

/**
 * Register New User
 * 
 * Creates a new user account with email and password.
 * - First registered user automatically becomes admin
 * - Subsequent users are regular users
 * - Password is automatically hashed by User model
 * - JWT token is created and set as HTTP-only cookie
 * 
 * @async
 * @param {Object} req - Express request object
 * @param {String} req.body.email - User email (must be unique and valid)
 * @param {String} req.body.name - User's full name
 * @param {String} req.body.password - User password (minimum 6 characters)
 * @param {Object} res - Express response object
 * @returns {Object} JSON response with tokenUser data
 * @throws {BadRequestError} If email already exists or required fields missing
 * 
 * @example
 * POST /api/v1/auth/register
 * {
 *   "email": "user@example.com",
 *   "name": "John Doe",
 *   "password": "Password123"
 * }
 * 
 * Response (201):
 * {
 *   "tokenUser": {
 *     "name": "John Doe",
 *     "userId": "507f1f77bcf86cd799439011",
 *     "role": "user"
 *   }
 * }
 */
const register = async (req, res) => {
  const { email, name, password } = req.body;

  const emailAlreadyExists = await User.findOne({ email });
  if (emailAlreadyExists)
    throw new CustomError.BadRequestError('Email already exists');

  const isFirstAccount = (await User.countDocuments({})) === 0;
  const role = isFirstAccount ? 'admin' : 'user';
  const user = await User.create({ name, email, password, role });
  const tokenUser = createTokenUser({ user: user });
  attachCookiesToResponse({ res, user: tokenUser });
  return res.status(StatusCodes.CREATED).json({ tokenUser });
}

/**
 * Login User
 * 
 * Authenticates user with email and password.
 * - Validates email and password are provided
 * - Finds user by email
 * - Compares provided password with stored hash
 * - Creates JWT token and sets as HTTP-only cookie
 * 
 * @async
 * @param {Object} req - Express request object
 * @param {String} req.body.email - User email
 * @param {String} req.body.password - User password
 * @param {Object} res - Express response object
 * @returns {Object} JSON response with tokenUser data
 * @throws {BadRequestError} If email or password missing
 * @throws {UnauthenticatedError} If user not found or password invalid
 * 
 * @example
 * POST /api/v1/auth/login
 * {
 *   "email": "user@example.com",
 *   "password": "Password123"
 * }
 * 
 * Response (200):
 * {
 *   "user": {
 *     "name": "John Doe",
 *     "userId": "507f1f77bcf86cd799439011",
 *     "role": "user"
 *   }
 * }
 */
const login = async (req, res) => {
  const { email, password } = req.body;
  if (!email || !password)
    throw new CustomError.BadRequestError('Please provide email and password');

  const user = await User.findOne({ email });
  if (!user)
    throw new CustomError.UnauthenticatedError('Invalid credentials');

  const isPasswordCorrect = await user.comparePassword(password);
  if (!isPasswordCorrect)
    throw new CustomError.UnauthenticatedError('Invalid credentials');

  const tokenUser = createTokenUser({ user: user });
  attachCookiesToResponse({ res, user: tokenUser });
  return res.status(StatusCodes.OK).json({ user: tokenUser });
}

/**
 * Logout User
 * 
 * Clears the JWT token cookie, effectively logging out the user.
 * Sets cookie expiration to immediate past date.
 * 
 * @async
 * @param {Object} req - Express request object
 * @param {Object} res - Express response object
 * @returns {Object} JSON response with logout confirmation
 * 
 * @example
 * GET /api/v1/auth/logout
 * 
 * Response (200):
 * {
 *   "msg": "User logged out!"
 * }
 */
const logout = async (req, res) => {
  res.cookie('token', 'logout', {
    httpOnly: true,
    expires: new Date(Date.now())
  });

  return res.status(StatusCodes.OK).json({ msg: 'User logged out!' });
}

module.exports = {
  register,
  login,
  logout
}
