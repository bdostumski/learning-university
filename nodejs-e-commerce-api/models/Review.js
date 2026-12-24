/**
 * Review Model
 * 
 * Represents product reviews and ratings in the e-commerce system.
 * - Stores user reviews with ratings, title, and comment
 * - Prevents duplicate reviews (one per user per product)
 * - Automatically calculates and updates product average rating
 * - Updates product review count
 * 
 * @module models/Review
 * @requires mongoose
 */

const mongoose = require('mongoose');

/**
 * Review Schema Definition
 * @typedef {Object} Review
 * @property {Number} rating - Review rating from 1-5 stars (required)
 * @property {String} title - Review title (max 100 characters)
 * @property {String} comment - Detailed review comment
 * @property {ObjectId} user - Reference to user who wrote the review
 * @property {ObjectId} product - Reference to reviewed product
 * @property {Date} createdAt - Timestamp when review was created
 * @property {Date} updatedAt - Timestamp when review was last updated
 */
const ReviewSchema = new mongoose.Schema({
  rating: {
    type: Number,
    min: 1,
    max: 5,
    required: [true, 'Please provide a rating between 1 and 5']
  },
  title: {
    type: String,
    trim: true,
    required: [true, 'Please provide a title for the review'],
    maxlength: [100, 'Title cannot be more than 100 characters']
  },
  comment: {
    type: String,
    required: [true, 'Please provide a comment']
  },
  user: {
    type: mongoose.Schema.ObjectId,
    ref: 'User',
    required: true
  },
  product: {
    type: mongoose.Schema.ObjectId,
    ref: 'Product',
    required: true
  },
}, { timestamps: true });

/**
 * Unique Index - Prevent Duplicate Reviews
 * 
 * Ensures only one review per user per product.
 * Prevents duplicate entries in the database.
 */
ReviewSchema.index({ product: 1, user: 1 }, { unique: true });

/**
 * Static Method - Calculate Average Rating
 * 
 * Aggregates all reviews for a product to calculate:
 * - Average rating (rounded up)
 * - Total number of reviews
 * 
 * Updates the Product model with these values.
 * 
 * @static
 * @async
 * @param {ObjectId} productId - The product to calculate rating for
 * 
 * @example
 * await Review.calculateAverageRating(productId);
 */
ReviewSchema.statics.calculateAverageRating = async function(productId) {
  const result = await this.aggregate([
    {
      $match: { product: productId }
    },
    {
      $group: {
        _id: null,
        averageRating: { $avg: '$rating' },
        numOfReviews: { $sum: 1 },
      },
    },
  ]);

  try {
    await this.model('Product').findOneAndUpdate({
      _id: productId
    }, {
      averageRating: Math.ceil(result[0]?.averageRating || 0),
      numOfReviews: result[0]?.numOfReviews || 0,
    });
  } catch (error) {
    console.error(error);
  }
}

/**
 * Post-save Middleware - Update Product Rating
 * 
 * After a review is saved, recalculate the product's average rating.
 * Keeps product rating synchronized with its reviews.
 * 
 * @listens save
 */
ReviewSchema.post('save', async function() {
  await this.constructor.calculateAverageRating(this.product);
});

/**
 * Post-remove Middleware - Update Product Rating
 * 
 * After a review is deleted, recalculate the product's average rating.
 * Keeps product rating synchronized with remaining reviews.
 * 
 * @listens remove
 */
ReviewSchema.post('remove', async function() {
  await this.constructor.calculateAverageRating(this.product);
});

module.exports = mongoose.model('Review', ReviewSchema);
