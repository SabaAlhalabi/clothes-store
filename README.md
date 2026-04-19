# StyleShop – Online Clothing Store

A full-stack web application for an online women's clothing store, built as a graduation project using PHP, MySQL, HTML, CSS, and Bootstrap.

---

## Features

- **User Authentication** – Register, login, and logout functionality with session management
- **Product Listing** – Browse all products in a responsive grid layout
- **Advanced Filtering** – Filter products by category, size, color, and price range
- **Search** – Search products by name or description
- **Shopping Cart** – Add items, update quantities, remove items, and view subtotals
- **Checkout & Orders** – Place orders and view order history
- **Responsive Design** – Mobile-friendly layout using Bootstrap 5

---

## Tech Stack

| Layer      | Technology              |
|------------|-------------------------|
| Frontend   | HTML5, CSS3, Bootstrap 5 |
| Backend    | PHP (procedural)        |
| Database   | MySQL                   |
| Server     | Apache (XAMPP)          |

---

## Project Structure

```
clothes-store/
├── index.php           # Homepage with hero section and featured products
├── products.php        # Products listing with filters and search
├── login.php           # User login
├── register.php        # User registration
├── cart.php            # Shopping cart
├── add_to_cart.php     # Add item to cart handler
├── orders.php          # Order history
├── logout.php          # Logout handler
├── includes/
│   ├── db.php          # Database connection
│   ├── header.php      # Navbar and HTML head
│   └── footer.php      # Footer and scripts
├── css/
│   └── style.css       # Custom styles
├── js/
│   └── main.js         # JavaScript interactions
└── database.sql        # Database schema and sample data
```

---

## Installation & Setup

### Requirements
- XAMPP (or any Apache + PHP + MySQL stack)
- PHP 7.4+
- MySQL 5.7+

### Steps

1. **Clone or download** this repository into your XAMPP `htdocs` folder:
   ```
   C:/xampp/htdocs/clothes-store/
   ```

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database:**
   - Open your browser and go to `http://localhost/phpmyadmin`
   - Click **New** and create a database named `clothes_store`
   - Select the database, go to the **Import** tab
   - Import the file `database.sql`

4. **Configure the database connection** (if needed):
   - Open `includes/db.php`
   - Update `DB_USER` and `DB_PASS` if your MySQL credentials are different

5. **Run the project:**
   - Open your browser and go to `http://localhost/clothes-store`

---

## Demo Credentials

A test user is included in the sample data:

| Field    | Value          |
|----------|----------------|
| Email    | test@test.com  |
| Password | 123456         |

---

## Database Schema

The database consists of 6 tables:

- **users** – Stores registered user accounts
- **categories** – Product categories (Dresses, Tops, Pants, Jackets, Accessories)
- **products** – Product catalog with price, size, color, and stock
- **cart** – Temporary cart items linked to users
- **orders** – Placed orders with total price and status
- **order_items** – Individual items within each order

---

## Screenshots

> Screenshots can be added here after running the project locally.

---

## Author

**Saba Alhalabi**  
Computer Systems Engineering Graduate  
Al-Azhar University, Gaza – 2022  
