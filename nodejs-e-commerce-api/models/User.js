/**
 * User Model
 * 
 * Represents a user in the e-commerce system with authentication and authorization.
 * - Handles user registration and login
 * - Password hashing using bcryptjs
 * - User roles: 'admin' or 'user'
 * 
 * @module models/User
 * @requires mongoose
 * @requires validator - For email validation
 * @requires bcryptjs - For password hashing
 */

const mongoose = require('mongoose');
const validator = require('validator');
const bcrypt = require('bcryptjs');

/**
 * User Schema Definition
 * @typedef {Object} User
 * @property {String} name - User's full name (3-50 characters)
 * @property {String} email - User's unique email address (must be valid email format)
 * @property {String} password - Hashed password (minimum 6 characters before hashing)
 * @property {String} role - User role: 'admin' or 'user' (default: 'user')
 */
const UserSchema = new mongoose.Schema({
  name: {
    type: String,
    require: [true, 'Plese provide name'],
    minlength: 3,
    maxlength: 50,
  },
  email: {
    type: String,
    unique: true,
    require: [true, 'Please provide email'],
    validate: {
      validator: validator.isEmail,
      message: 'Please provide valid email'
    }
  },
  password: {
    type: String,
    require: [true, 'Please provide password'],
    minlength: 6
  },
  role: {
    type: String,
    enum: ['admin', 'user'],
    default: 'user'
  }
});

/**
 * Pre-save Middleware - Hash Password
 * 
 * Automatically hashes the password before saving to database using bcrypt.
 * Only executes if password field is modified to avoid re-hashing on other updates.
 * Uses salt rounds of 10 for security.
 * 
 * @listens save
 */
UserSchema.pre('save', async function() {
  if (!this.isModified('password'))
    return;

  const salt = await bcrypt.genSalt(10);
  this.password = await bcrypt.hash(this.password, salt);
});

/**
 * Instance Method - Compare Password
 * 
 * Compares a candidate password with the hashed password stored in database.
 * Used during login to verify user credentials.
 * 
 * @method comparePassword
 * @async
 * @param {String} canditatePassword - The password to compare (usually from login form)
 * @returns {Promise<Boolean>} - True if passwords match, false otherwise
 * 
 * @example
 * const user = await User.findOne({ email });
 * const isMatch = await user.comparePassword(passwordFromForm);
 */
UserSchema.methods.comparePassword = async function(canditatePassword) {
  const isMatch = await bcrypt.compare(canditatePassword, this.password);
  return isMatch;
}

module.exports = mongoose.model('User', UserSchema);
