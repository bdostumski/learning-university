const Order = require('../models/Order');
const Product = require('../models/Product');

const { StatusCodes } = require('http-status-codes');
const checkPermissions = require('../utils/checkPermissions');
const CustomError = require('../errors');

const fakeStripeAPI = async ({ amount, currencty }) => {
  const client_secret = 'someRandomValue';
  return { client_secret, amount };
}

const createOrder = async (req, res) => {
  const { items: cartItems, tax, shippingFee } = req.body;

  if (!cartItems || cartItems.length < 1) {
    throw new CustomError.BadRequestError('No cart items provided');
  }
  if (!tax || !shippingFee) {
    throw new CustomError.BadRequestError(
      'Please provide tax and shipping fee'
    );
  }

  let orderItems = [];
  let subtotal = 0;

  for (const item of cartItems) {
    const dbProduct = await Product.findOne({ _id: item.product });
    if (!dbProduct) {
      throw new CustomError.NotFoundError(
        `No product with id : ${item.product}`
      );
    }
    const { name, price, image, _id } = dbProduct;
    const singleOrderItem = {
      amount: item.amount,
      name,
      price,
      image,
      product: _id,
    };

    orderItems = [...orderItems, singleOrderItem];
    subtotal += item.amount * price;
  }

  const total = tax + shippingFee + subtotal;
  const paymentIntent = await fakeStripeAPI({
    amount: total,
    currency: 'usd',
  });

  const order = await Order.create({
    orderItems,
    total,
    subtotal,
    tax,
    shippingFee,
    clientSecret: paymentIntent.client_secret,
    user: req.user.userId,
  });

  res
    .status(StatusCodes.CREATED)
    .json({ order, clientSecret: order.clientSecret });
};

const getAllOrders = async (req, res) => {
  const orders = await Order.find({});
  res.status(StatusCodes.OK).json({ orders, count: orders.length });
}

const getSingleOrder = async (req, res) => {
  const { id: orderId } = req.params;
  const order = await Order.findOne({ _id: orderId });
  if (!order)
    throw new CustomError.NotFoundError(`No order with id : ${orderId}`);

  checkPermissions(req.user, order.user);
  res.status(StatusCodes.OK).json({ order });
}

const getCurrentUserOrders = async (req, res) => {
  const orders = await Order.find({ user: req.user.userId });
  res.status(StatusCodes.OK).json({ orders, count: orders.length });
}

const updateOrder = async (req, res) => {
  const { id: orderId } = req.params;
  const { paymentIntentId } = req.body;

  const order = await Order.findOne({ _id: orderId });
  if (!order)
    throw new CustomError.NotFoundError(`No order with id : ${orderId}`);
  checkPermissions(req.user, order.user);

  order.paymentIntentId = paymentIntentId;
  order.status = 'paid';
  await order.save();

  res.status(StatusCodes.OK).json({ order });
}

const calculateTotal = async (req, res) => {
  const { items } = req.body;

  if (!items || !Array.isArray(items) || items.length < 1) {
    throw new CustomError.BadRequestError('No items provided for calculation');
  }

  let subtotal = 0;

  for (const item of items) {
    if (!item.price || !item.quantity) {
      throw new CustomError.BadRequestError(
        'Each item must have price and quantity'
      );
    }
    subtotal += item.price * item.quantity;
  }

  res.status(StatusCodes.OK).json({
    subtotal,
    message: 'Total calculated successfully'
  });
}

module.exports = {
  createOrder,
  getAllOrders,
  getSingleOrder,
  getCurrentUserOrders,
  updateOrder,
  calculateTotal
}
