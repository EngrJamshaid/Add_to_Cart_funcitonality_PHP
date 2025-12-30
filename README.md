# Shopping Cart Project (Add to Cart Functionality)

## Overview
This is a simple **Add to Cart** feature implemented using **PHP**, **MySQL**, and **Bootstrap 5**.  
Users can view products from the database and add them to their shopping cart. The cart prevents duplicate products and shows alerts accordingly.

---

## Features
- Display products dynamically from the `shopping` table in MySQL.
- Add products to cart (`buy` table) using **POST** request.
- Prevent duplicate products in the cart.
- Shows alert messages for success or duplicate products.
- Responsive UI using Bootstrap 5.

---

## Database Structure

### 1. `shopping` table
Holds the available products:

| Column   | Type         | Description         |
|----------|-------------|-------------------|
| id       | INT         | Primary Key        |
| name     | VARCHAR(50) | Product Name       |
| price    | DECIMAL     | Product Price      |
| image    | VARCHAR(255)| Product Image URL  |

### 2. `buy` table
Holds the cart items:

| Column   | Type         | Description         |
|----------|-------------|-------------------|
| id       | INT         | Primary Key        |
| name     | VARCHAR(50) | Product Name       |
| price    | DECIMAL     | Product Price      |
| image    | VARCHAR(255)| Product Image URL  |
| quantity | INT         | Quantity (default 1)|

---

## How It Works

1. **Display Products:**
   - Products are fetched from `shopping` table using PHP & MySQL.
   - Each product is displayed inside a Bootstrap card with:
     - Product image
     - Product name
     - Product price
     - Add to Cart button

2. **Add to Cart Functionality:**
   - When the user clicks **Add to Cart**, a **POST** request is sent with hidden input fields:
     - `productname`
     - `productprice`
     - `productimage`
   - PHP checks if the product already exists in the `buy` table:
     ```php
     $cartdata = "SELECT * FROM buy WHERE name = '$productname'";
     ```
   - If exists → show alert: `Product already in cart`.
   - If not → insert into `buy` table and show alert: `Product added to cart`.

3. **Alert Messages:**
   - Success alert (green) if product is added.
   - Warning alert (yellow) if product already exists.

