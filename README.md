# 📦 Inventory Management System - Laravel

A simple Inventory Management System built with Laravel, following MVC architecture principles and Atomic Design for scalable and maintainable UI structure.

This project allows users to manage products with basic CRUD operations, pagination, and clean separation of concerns. It is intended as a learning project to practice Laravel fundamentals, database migrations, seeders, routing, controllers, Blade views, and Tailwind CSS integration.

---

## 🚀 Features

- ✅ Product listing with pagination
- ✅ Create new products
- ✅ Edit existing products
- ✅ Delete products with confirmation
- ✅ Database seeding with sample data
- ✅ MVC architecture
- ✅ Atomic Design structure for UI components
- ✅ Tailwind CSS styling
- ✅ SQLite database for local development

---

## 🧱 Tech Stack

- **PHP** 8+
- **Laravel** 12
- **SQLite**
- **Blade Templates**
- **Tailwind CSS**
- **Vite**
- **Git & GitHub**

---

## 📁 Project Structure

```text
app/
 └── Http/
     └── Controllers/
         └── Web/
             └── ProductoController.php

resources/
 └── views/
     ├── layouts/
     ├── components/
     │   ├── atoms/
     │   ├── molecules/
     │   └── organisms/
     └── products/
         └── posts/
             ├── index.blade.php
             ├── create.blade.php
             ├── edit.blade.php

database/
 ├── migrations/
 ├── seeders/
 └── database.sqlite

⚙️ Installation
1️⃣ Clone the repository
git clone https://github.com/YOUR_USERNAME/Proyecto-Inventario-Laravel.git
cd Proyecto-Inventario-Laravel

2️⃣ Install dependencies
composer install
npm install

3️⃣ Environment configuration

Copy the environment file:

cp .env.example .env


Generate application key:

php artisan key:generate


Make sure your .env file uses SQLite:

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite


Create the database file if it does not exist:

touch database/database.sqlite


4️⃣ Run migrations and seeders
php artisan migrate
php artisan db:seed


This will create the products table and populate it with sample data.


5️⃣ Run the application

Start the backend server:

php artisan serve


Start Vite for frontend assets:

npm run dev


Open in browser:

http://localhost:8000


🧪 Sample Credentials

This project does not require authentication.

🧠 Architectural Principles
MVC (Model - View - Controller)

Model: Represents database entities (Product).

View: Blade templates responsible only for presentation.

Controller: Handles requests and coordinates data flow.

Atomic Design

UI components are structured into:

Atoms: Basic UI elements (buttons, labels).

Molecules: Groups of atoms (cards, inputs).

Organisms: Larger UI sections (navbar, forms, tables).

This promotes reusability and scalability.


📈 Future Improvements

Authentication and roles

Validation feedback UI

Modal confirmations

Search and filtering

Image upload for products

API endpoints


👩‍💻 Author

Maria Victoria Viloria Anaya
Software Development Student
Colombia

📄 License

This project is open-source and available for educational purposes.



