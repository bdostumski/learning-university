/**
 * Order Model
 * 
 * Represents customer orders in the e-commerce system.
 * - Stores order details: items, pricing, shipping
 * - Tracks order status and payment information
 * - Contains line items with product references
 * 
 * @module models/Order
 * @requires mongoose
 */

const mongoose = require('mongoose');

/**
 * Single Order Item Schema
 * 
 * Represents a single product item within an order.
 * Stores snapshot of product data at order time.
 * 
 * @typedef {Object} SingleOrderItem
 * @property {String} name - Product name at time of order
 * @property {String} image - Product image at time of order
 * @property {Number} price - Product price at time of order
 * @property {Number} amount - Quantity ordered
 * @property {ObjectId} product - Reference to Product model
 */
const SingleOrderItemSchema = mongoose.Schema({
  name: { type: String, required: true },
  image: { type: String, required: true },
  price: { type: Number, required: true },
  amount: { type: Number, required: true },
  product: {
    type: mongoose.Schema.ObjectId,
    ref: 'Product',
    required: true,
  },
});

/**
 * Order Schema Definition
 * @typedef {Object} Order
 * @property {Number} tax - Calculated tax amount
 * @property {Number} shippingFee - Shipping cost
 * @property {Number} subtotal - Order subtotal before tax
 * @property {Number} total - Final order total (subtotal + tax + shipping)
 * @property {SingleOrderItem[]} orderItems - Array of ordered items
 * @property {String} status - Order status: 'pending' | 'failed' | 'paid' | 'delivered' | 'canceled'
 * @property {ObjectId} user - Reference to user who placed order
 * @property {String} clientSecret - Stripe client secret for payment
 * @property {String} paymentIntentId - Stripe payment intent ID
 * @property {Date} createdAt - Timestamp when order was created
 * @property {Date} updatedAt - Timestamp when order was last updated
 */
const OrderSchema = mongoose.Schema(
  {
    tax: {
      type: Number,
      required: true,
    },
    shippingFee: {
      type: Number,
      required: true,
    },
    subtotal: {
      type: Number,
      required: true,
    },
    total: {
      type: Number,
      required: true,
    },
    orderItems: [SingleOrderItemSchema],
    status: {
      type: String,
      enum: ['pending', 'failed', 'paid', 'delivered', 'canceled'],
      default: 'pending',
    },
    user: {
      type: mongoose.Schema.ObjectId,
      ref: 'User',
      required: true,
    },
    clientSecret: {
      type: String,
      required: true,
    },
    paymentIntentId: {
      type: String,
    },
  },
  { timestamps: true }
);

module.exports = mongoose.model('Order', OrderSchema);
