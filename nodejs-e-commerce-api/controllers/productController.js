const Product = require('../models/Product');
const CustomError = require('../errors');
const { StatusCodes } = require('http-status-codes');
const path = require('path');

const createProduct = async (req, res) => {
  req.body.user = req.user.userId;
  const product = await Product.create(req.body);
  res.status(StatusCodes.CREATED).json({ product });
}

const getAllProducts = async (req, res) => {
  const products = await Product.find({});
  res.status(StatusCodes.OK).json({ products, count: products.length });
}

const getSingleProduct = async (req, res) => {
  const { id: productId } = req.params;
  const product = await Product.findOne({ _id: productId })
    .populate('reviews');

  if (!product)
    throw new CustomError.NotFoundError(`No product with id : ${productId}`);
  res.status(StatusCodes.OK).json({ product });
}

const updateProduct = async (req, res) => {
  const { id: productId } = req.params;
  const product = await Product.findOneAndUpdate({ _id: productId }, req.body, { new: true, runValidators: true });
  if (!product)
    throw new CustomError.NotFoundError(`No product with id : ${productId}`);
  res.status(StatusCodes.OK).json({ product });
}

const deleteProduct = async (req, res) => {
  const { id: productId } = req.params;
  const product = await Product.findByIdAndDelete(productId);
  if (!product)
    throw new CustomError.NotFoundError(`No product with id : ${productId}`);
  res.status(StatusCodes.OK).json({ message: 'Product deleted successfully' });
}

const uploadImage = async (req, res) => {
  if (!req.files)
    throw new CustomError.BadRequestError('Please upload file');

  const productImage = req.files.image;
  if (!productImage.mimetype.startsWith('image'))
    throw new CustomError.BadRequestError('Please upload an image file');

  const maxSize = 1024 * 1024;
  if (productImage.size > maxSize)
    throw new CustomError.BadRequestError(`Please upload an image less than ${maxSize}`);

  // Get product ID from form data
  const productId = req.body.product;
  if (!productId)
    throw new CustomError.BadRequestError('Please provide product ID');

  // Verify product exists
  const product = await Product.findById(productId);
  if (!product)
    throw new CustomError.NotFoundError(`No product with id: ${productId}`);

  // Upload image file
  const imagePath = path.join(__dirname, `../public/uploads/${productImage.name}`);
  await productImage.mv(imagePath);

  // Update product with new image path
  const imageName = `/uploads/${productImage.name}`;
  const updatedProduct = await Product.findByIdAndUpdate(
    productId,
    { image: imageName },
    { new: true, runValidators: true }
  );

  res.status(StatusCodes.OK).json({ product: updatedProduct });
}

module.exports = {
  createProduct,
  getAllProducts,
  getSingleProduct,
  updateProduct,
  deleteProduct,
  uploadImage
}
