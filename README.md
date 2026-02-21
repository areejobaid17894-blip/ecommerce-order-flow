# 🛒 E-Commerce Laravel Application

## 📌 Overview

This project is a simplified **E-Commerce system** built with **Laravel**.

It includes:

- ✅ MVC-based Web application (Blade + Tailwind CSS)
- ✅ RESTful API endpoints
- ✅ Service-based business logic (CartService, CheckoutService)
- ✅ Authentication (Web + Sanctum for API)
- ✅ Swagger (OpenAPI) annotations prepared

The project demonstrates separation of concerns, reusable business logic, and support for both web and API consumers.

---

## ⚠️ Important Note

Due to personal unavailability over the weekend, the project is **not 100% completed**.

The following were implemented:

- Full MVC structure
- Cart functionality
- Checkout logic
- Order creation
- Swagger annotations for APIs

However:

- Swagger UI documentation is **not fully finalized**
- Some API endpoints are partially documented
- Some edge-case validations may still require refinement

I sincerely apologize for not being able to fully complete and polish the project within the expected timeframe.

---

## 🧱 Architecture

The project follows a clean architecture approach:

- **Controllers**
  - Handle HTTP requests
  - Separate Web and API handling
- **Services**
  - Business logic is centralized
  - CartService
  - CheckoutService
- **Models**
  - Product
  - Order
  - OrderItem
- **Views**
  - Blade templates styled using Tailwind CSS
- **Authentication**
  - Web session-based authentication
  - API authentication using Laravel Sanctum

---

## 🚀 Implemented Features

### 👤 Authentication
- User registration
- User login
- Session-based auth (web)
- Sanctum-based auth (API)

---

### 🛍 Products
- Product listing page
- API endpoint to list products
- Stock management support

---

### 🛒 Cart
- Add to cart
- Remove from cart
- Quantity handling
- Cart total calculation
- Session-based cart storage

---

### 💳 Checkout (Cash on Delivery)
- Stock validation before checkout
- Order creation
- Order item creation
- Stock reduction after purchase
- Cart clearing after checkout
- Works for both Web and API

---

### 📦 Admin
- View orders
- Refund functionality (basic structure implemented)

---

### 📘 Swagger (OpenAPI)

- Swagger annotations added to controllers
- API structure documented in code
- Swagger documentation not fully finalized or polished

---

## 🗄 Database

Default database: **SQLite**

Tables include:

- users
- products
- orders
- order_items

---

## 🛠 Installation

1. Clone the repository

```bash
git clone <repository-url>
cd ecommerce
```

2. Install dependencies

```bash
composer install
```

3. Copy environment file

```bash
cp .env.example .env
```

4. Generate app key

```bash
php artisan key:generate
```

5. Run migrations

```bash
php artisan migrate
```

6. Serve application

```bash
php artisan serve
```

Application will run at:

```
http://127.0.0.1:8000
```

---

## 🧪 How To Test (Web)

1. Register a new user
2. Login
3. Go to `/products`
4. Add items to cart
5. Open `/cart`
6. Proceed to checkout
7. Confirm order
8. Check database for created order and order_items

---

## 🧪 How To Test (API)

### 1️⃣ Register user

POST `/api/register`

### 2️⃣ Login to receive token

POST `/api/login`

Copy the returned token.

### 3️⃣ Use token for authenticated routes

Add header:

```
Authorization: Bearer YOUR_TOKEN
```

### 4️⃣ Test endpoints

- GET `/api/products`
- POST `/api/cart/add`
- GET `/api/cart`
- POST `/api/checkout`

---

## 🔐 Authentication Details

- Web routes use `auth` middleware
- API routes use `auth:sanctum`

---

## 📌 Known Limitations

- Swagger UI not fully completed
- No frontend framework (Blade only)
- No payment gateway integration (Cash on Delivery only)
- Limited validation on some endpoints
- No advanced order status tracking

---

## 💬 Final Note

I built both:

- Full MVC Web application
- RESTful APIs with Swagger annotations

Unfortunately, I was unavailable during the weekend and could not fully finalize documentation and polish all features.

I apologize for that and appreciate your understanding.

Thank you for reviewing this project.