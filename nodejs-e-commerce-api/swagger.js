const swaggerJsdoc = require('swagger-jsdoc');

const options = {
  definition: {
    openapi: '3.0.0',
    info: {
      title: 'E-Commerce API Documentation',
      description: 'Complete REST API documentation for Node.js E-Commerce application with authentication, product management, reviews, and orders',
      version: '1.0.0',
      contact: {
        name: 'API Support',
        email: 'support@ecommerce.com',
      },
      license: {
        name: 'ISC',
      },
    },
    servers: [
      {
        url: 'http://localhost:3000/api/v1',
        description: 'Development Server',
      },
      {
        url: 'https://api.ecommerce.com/api/v1',
        description: 'Production Server',
      },
    ],
    components: {
      securitySchemes: {
        bearerAuth: {
          type: 'http',
          scheme: 'bearer',
          bearerFormat: 'JWT',
          description: 'JWT token for authentication',
        },
      },
      responses: {
        UnauthorizedError: {
          description: 'Unauthorized - authentication required or token invalid',
          content: {
            'application/json': {
              schema: {
                $ref: '#/components/schemas/Error',
              },
            },
          },
        },
      },
      schemas: {
        User: {
          type: 'object',
          required: ['name', 'email', 'password'],
          properties: {
            id: {
              type: 'string',
              description: 'User unique identifier',
            },
            name: {
              type: 'string',
              description: 'User full name',
              example: 'John Doe',
            },
            email: {
              type: 'string',
              format: 'email',
              description: 'User email address',
              example: 'john@example.com',
            },
            password: {
              type: 'string',
              description: 'User password (hashed)',
              example: 'SecurePassword123',
            },
            role: {
              type: 'string',
              enum: ['user', 'admin'],
              description: 'User role in the system',
              example: 'user',
            },
            createdAt: {
              type: 'string',
              format: 'date-time',
              description: 'Account creation timestamp',
            },
            updatedAt: {
              type: 'string',
              format: 'date-time',
              description: 'Last update timestamp',
            },
          },
        },
        Product: {
          type: 'object',
          required: ['name', 'price', 'description'],
          properties: {
            id: {
              type: 'string',
              description: 'Product unique identifier',
            },
            name: {
              type: 'string',
              description: 'Product name',
              example: 'Laptop Pro',
            },
            price: {
              type: 'number',
              description: 'Product price in USD',
              example: 999.99,
            },
            description: {
              type: 'string',
              description: 'Product description',
              example: 'High-performance laptop with 16GB RAM',
            },
            image: {
              type: 'string',
              description: 'Product image URL',
              example: 'https://example.com/images/laptop.jpg',
            },
            category: {
              type: 'string',
              description: 'Product category',
              example: 'Electronics',
            },
            inventory: {
              type: 'integer',
              description: 'Number of items in stock',
              example: 50,
            },
            rating: {
              type: 'number',
              description: 'Average product rating (0-5)',
              example: 4.5,
            },
            numOfReviews: {
              type: 'integer',
              description: 'Number of reviews',
              example: 25,
            },
            createdAt: {
              type: 'string',
              format: 'date-time',
            },
            updatedAt: {
              type: 'string',
              format: 'date-time',
            },
          },
        },
        Review: {
          type: 'object',
          required: ['title', 'rating', 'comment', 'product'],
          properties: {
            id: {
              type: 'string',
              description: 'Review unique identifier',
            },
            title: {
              type: 'string',
              description: 'Review title',
              example: 'Great product!',
            },
            rating: {
              type: 'integer',
              minimum: 1,
              maximum: 5,
              description: 'Rating from 1 to 5',
              example: 5,
            },
            comment: {
              type: 'string',
              description: 'Review comment',
              example: 'This product exceeded my expectations',
            },
            product: {
              type: 'string',
              description: 'Product ID being reviewed',
            },
            user: {
              type: 'string',
              description: 'User ID who created the review',
            },
            createdAt: {
              type: 'string',
              format: 'date-time',
            },
            updatedAt: {
              type: 'string',
              format: 'date-time',
            },
          },
        },
        Order: {
          type: 'object',
          required: ['orderItems', 'shippingAddress', 'total'],
          properties: {
            id: {
              type: 'string',
              description: 'Order unique identifier',
            },
            orderItems: {
              type: 'array',
              description: 'Items in the order',
              items: {
                type: 'object',
                properties: {
                  product: {
                    type: 'string',
                    description: 'Product ID',
                  },
                  name: {
                    type: 'string',
                  },
                  price: {
                    type: 'number',
                  },
                  image: {
                    type: 'string',
                  },
                  amount: {
                    type: 'integer',
                    description: 'Quantity',
                  },
                },
              },
            },
            total: {
              type: 'number',
              description: 'Total order amount',
              example: 1999.98,
            },
            subtotal: {
              type: 'number',
              description: 'Subtotal before taxes/shipping',
            },
            tax: {
              type: 'number',
              description: 'Tax amount',
            },
            shippingFee: {
              type: 'number',
              description: 'Shipping fee',
            },
            shippingAddress: {
              type: 'object',
              properties: {
                street: {
                  type: 'string',
                },
                city: {
                  type: 'string',
                },
                state: {
                  type: 'string',
                },
                zipCode: {
                  type: 'string',
                },
                country: {
                  type: 'string',
                },
              },
            },
            status: {
              type: 'string',
              enum: ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'],
              description: 'Order status',
              example: 'pending',
            },
            user: {
              type: 'string',
              description: 'User ID who placed the order',
            },
            createdAt: {
              type: 'string',
              format: 'date-time',
            },
            updatedAt: {
              type: 'string',
              format: 'date-time',
            },
          },
        },
        Error: {
          type: 'object',
          properties: {
            msg: {
              type: 'string',
              description: 'Error message',
            },
            statusCode: {
              type: 'integer',
              description: 'HTTP status code',
            },
          },
        },
      },
    },
    security: [
      {
        bearerAuth: [],
      },
    ],
  },
  apis: [
    './routes/authRoute.js',
    './routes/userRoute.js',
    './routes/productRoute.js',
    './routes/reviewRoute.js',
    './routes/orderRoute.js',
  ],
};

const swaggerSpec = swaggerJsdoc(options);

module.exports = swaggerSpec;
