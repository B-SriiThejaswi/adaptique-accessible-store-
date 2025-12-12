# Adaptique Accessible Store

Adaptique Accessible Store is a PHP-based e-commerce website that provides assistive and accessibility-focused products such as wheelchairs, walking sticks, hearing aids, and other supportive devices.

![Home page of Adaptique Accessible Store](assets/images/hero-accessible.png)


## Features

- Browse accessible products with images, descriptions, and prices.
- View individual product details before adding them to the cart.
- Add items to the cart, update quantities, and remove items.
- User registration, login, logout, and view-my-orders pages.
- Complete checkout flow that stores orders in the database.
- Admin panel to add, edit, delete products, and manage orders and order status.

## Tech Stack

- PHP
- MySQL
- HTML, CSS, JavaScript
- XAMPP (Apache + MySQL) for local development

## Getting Started

1. **Clone the repository**

- git clone https://github.com/B-SriiThejaswi/adaptique-accessible-store-.git
cd adaptique-accessible-store-

2. **Set up the database**

- Open **phpMyAdmin** from your XAMPP control panel.
- Create a new database (for example, `adaptique_store`).
- Import the `database.sql` file from this project into that database.

3. **Configure database connection**

- Open `config/db.php` in a code editor.
- Update the database name, username, and password to match your local MySQL settings (for example, `root` with no password on XAMPP).

4. **Run the project locally**

- Make sure the project folder is inside `C:\xampp\htdocs\` (for example, `C:\xampp\htdocs\adaptique_store`).
- Start **Apache** and **MySQL** from the XAMPP control panel.
- In your browser, go to `http://localhost/adaptique_store`.

5. **Access the admin panel**

- Open `http://localhost/adaptique_store/admin/` in your browser.
- Log in with the admin credentials defined in the database (see the `admin` or `users` table inside `database.sql`).

## Project Structure

- `index.php` – Landing page and main storefront.
- `products.php` – Product listing page.
- `product_details.php` – Single product details.
- `cart.php` – Shopping cart.
- `checkout.php` and `place_order.php` – Checkout and order placement.
- `my_orders.php` – User order history.
- `admin/` – Admin dashboard, product management, and order management.
- `assets/css/style.css` – Main styles.
- `assets/images/` – Product and UI images.
- `config/db.php` – Database configuration.
- `database.sql` – Database schema and initial data.

![Checkout page screenshot](assets/images/output.png)


## Future Enhancements

- Improve accessibility with additional ARIA attributes and keyboard navigation.
- Add search and category filters for products.
- Integrate payment gateway for online payments.

