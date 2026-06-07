# MyWatch - WooCommerce E-commerce Store

A modern, highly optimized e-commerce platform specializing in watches, fully tailored for the Vietnamese market. Built on top of WordPress and WooCommerce, featuring custom automated QR payments and localized checkout workflows.

---

## 🚀 Key Features

* **VietQR Automated Payments:** Integrated VietQR payment gateway (`wc-gateway-vietqr.php`) allowing customers to scan dynamic QR codes for instant bank transfers.
* **Localized Checkout Flow:** Streamlined checkout process using hierarchical dropdown selectors for Vietnamese locations (Provinces/Districts/Wards) to reduce cart abandonment.
* **WooCommerce Theme Customization:** Developed custom hooks, CSS overrides, and dynamic promotional blocks using a **Flatsome Child Theme** without touching core files.
* **Enhanced Engagement Widgets:** Integrated Facebook Comments, related posts suggestions, and contact widgets directly into single product and article layouts.
* **SEO & Performance Optimized:** Implemented semantic HTML, optimized stylesheets, and configured Yoast SEO for maximum search visibility.

---

## 🛠️ Technology Stack

* **Backend:** PHP, WordPress Core
* **E-commerce:** WooCommerce
* **Frontend:** Flatsome Theme, Flatsome Child Theme, HTML5, CSS3, JavaScript
* **Database:** MySQL
* **APIs & Integrations:** VietQR API, Facebook Comments SDK, Formilla Live Chat

---

## 📂 Project Structure & Key Customizations

This repository contains the full WordPress setup. The primary custom-developed logic can be found in the following directories:

* 📄 **[`wp-content/themes/flatsome-child/functions.php`](./wp-content/themes/flatsome-child/functions.php):** Contains custom filters and hooks for WooCommerce summaries, related post layouts, and Facebook Comment integration.
* 🎨 **[`wp-content/themes/flatsome-child/style.css`](./wp-content/themes/flatsome-child/style.css):** Custom CSS overrides for the related post grids and layout responsive styling.
* 🔌 **[`wp-content/plugins/vietqr/`](./wp-content/plugins/vietqr/):** Custom payment gateway integration plugin for bank transfer via dynamic QR.
* 🔌 **[`wp-content/plugins/chowordpress-woocommerce-vietnam-checkout/`](./wp-content/plugins/chowordpress-woocommerce-vietnam-checkout/):** Code handling localized checkout address dropdowns.

---

## ⚙️ Installation & Local Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/mywatch-ecommerce-store.git
   ```

2. **Database Configuration:**
   * Create a local MySQL database named `my_watch`.
   * Import your database backup (if available).
   * Update your database credentials in `wp-config.php`:
     ```php
     define( 'DB_NAME', 'my_watch' );
     define( 'DB_USER', 'your_username' );
     define( 'DB_PASSWORD', 'your_password' );
     define( 'DB_HOST', 'localhost' );
     ```

3. **Web Server Setup:**
   * Point your local development server (XAMPP, Laragon, or LocalWP) to the project root directory.
   * Access the dashboard at `http://localhost/wp-admin`.

---

## 📸 Screenshots

*(Add screenshots of the Homepage, Product Page, VietQR Payment Flow, and Localized Checkout here to make your repository stand out!)*

---

## 📄 License

This project is licensed under the GPL-2.0 License.
