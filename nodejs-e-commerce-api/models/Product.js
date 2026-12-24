/**
 * Product Model
 * 
 * Represents a product in the e-commerce catalog.
 * - Stores product details: name, price, description, images
 * - Manages product categories and companies
 * - Tracks inventory and product ratings
 * - Virtual relationship with reviews
 * 
 * @module models/Product
 * @requires mongoose
 */

const mongoose = require('mongoose');

/**
 * Product Schema Definition
 * @typedef {Object} Product
 * @property {String} name - Product name (max 100 characters)
 * @property {Number} price - Product price in currency units
 * @property {String} description - Product description (max 1000 characters)
 * @property {String} image - Path to product image (default: '/uploads/example.jpg')
 * @property {String} category - Product category: 'office' | 'kitchen' | 'bedroom'
 * @property {String} company - Product manufacturer: 'ikea' | 'liddy' | 'marcos'
 * @property {String[]} colors - Available product colors (default: ['#222'])
 * @property {Boolean} featured - Whether product is featured on homepage (default: false)
 * @property {Boolean} freeShipping - Whether product has free shipping (default: false)
 * @property {Number} inventory - Number of units in stock (default: 15)
 * @property {Number} averageRating - Average rating calculated from reviews (default: 0)
 * @property {Number} numOfReviews - Total number of reviews (default: 0)
 * @property {ObjectId} user - Reference to admin user who created product
 * @property {Date} createdAt - Timestamp when product was created
 * @property {Date} updatedAt - Timestamp when product was last updated
 */
const ProductSchema = new mongoose.Schema(
  {
    name: {
      type: String,
      trim: true,
      required: [true, 'Please provide product name'],
      maxlength: [100, 'Name can not be more than 100 characters'],
    },
    price: {
      type: Number,
      required: [true, 'Please provide product price'],
      default: 0,
    },
    description: {
      type: String,
      required: [true, 'Please provide product description'],
      maxlength: [1000, 'Description can not be more than 1000 characters'],
    },
    image: {
      type: String,
      default: '/uploads/example.jpg',
    },
    category: {
      type: String,
      required: [true, 'Please provide product category'],
      enum: ['office', 'kitchen', 'bedroom'],
    },
    company: {
      type: String,
      required: [true, 'Please provide company'],
      enum: {
        values: ['ikea', 'liddy', 'marcos'],
        message: '{VALUE} is not supported',
      },
    },
    colors: {
      type: [String],
      default: ['#222'],
      required: true,
    },
    featured: {
      type: Boolean,
      default: false,
    },
    freeShipping: {
      type: Boolean,
      default: false,
    },
    inventory: {
      type: Number,
      required: true,
      default: 15,
    },
    averageRating: {
      type: Number,
      default: 0,
    },
    numOfReviews: {
      type: Number,
      default: 0,
    },
    user: {
      type: mongoose.Types.ObjectId,
      ref: 'User',
      required: true,
    },
  },
  {
    timestamps: true,
    toJSON: { virtuals: true },
    toObject: { virtuals: true }
  }
);

/**
 * Virtual - Reviews
 * 
 * Creates a virtual field that populates all reviews for this product.
 * Not stored in database, calculated on query.
 * Accessible via product.reviews after populate()
 */
ProductSchema.virtual('reviews',
  {
    ref: 'Review',
    localField: '_id',
    foreignField: 'product',
    justOne: false,
    match: { }
  }
);

/**
 * Pre-remove Middleware - Delete Associated Reviews
 * 
 * When a product is deleted, automatically delete all reviews associated with it.
 * Prevents orphaned review records in the database.
 * 
 * @listens remove
 */
ProductSchema.pre('remove', async function(next) {
  await this.model('Review').deleteMany({ product: this._id });
});

module.exports = mongoose.model('Product', ProductSchema);
