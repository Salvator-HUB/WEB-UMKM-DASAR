# UMKM Management System Documentation

## Installation Guide

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL

### Steps
1. **Clone the repository** (if applicable) or extract the source code.
2. **Install PHP dependencies**:
    ```bash
    composer install
    ```
3. **Install Node.js dependencies**:
    ```bash
    npm install
    ```
4. **Configure Environment**:
    - Copy `.env.example` to `.env`:
        ```bash
        cp .env.example .env
        ```
    - Update database credentials in `.env`:
        ```env
        DB_DATABASE=your_database_name
        DB_USERNAME=your_username
        DB_PASSWORD=your_password
        ```
5. **Generate Application Key**:
    ```bash
    php artisan key:generate
    ```
6. **Run Migrations**:
    ```bash
    php artisan migrate
    ```
7. **Build Assets**:
    ```bash
    npm run build
    ```
8. **Serve Application**:
    ```bash
    php artisan serve
    ```

## User Guide

### Roles
- **Admin**: Manages the entire platform (Users, Categories).
- **UMKM Owner**: Manages their own store profile and products.
- **Public**: Views and searches for products.

### Admin Features
1. **Login**: Access the admin dashboard via `/login`.
2. **User Management**: Create, edit, and delete users. Assign roles (Admin/UMKM).
3. **Category Management**: Create, edit, and delete product categories.
4. **Dashboard**: View overview of system activities.

### UMKM Owner Features
1. **Login/Register**: Register as a new user or login.
2. **Profile Management**: Update UMKM name, description, address, and logo.
3. **Product Management**:
    - **Add Product**: Upload product image, set price, stock, and category.
    - **Edit Product**: Update product details.
    - **Delete Product**: Remove products from the listing.

### Public Features
1. **Homepage**: View latest products from all UMKMs.
2. **Search**: Search products by name, description, category, or UMKM name.
3. **Filter**: Filter products by category.
4. **Product Detail**: View detailed information about a product and the UMKM selling it.
