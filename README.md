# Food & Recipes

A responsive recipe website built for the Grade 3 Dynamic Website project using **PHP, MySQL, PDO, and Bootstrap 5**.

## Features

### Public website
- Homepage reads published recipes from MySQL.
- Browse recipes by category and search recipe titles, descriptions, and ingredients.
- Recipe details page with ingredients, step-by-step instructions, preparation time, cooking time, servings, and difficulty.
- Responsive layout with a food-inspired orange, herb-green, and warm-cream palette.

### Admin dashboard
- Protected admin sign-in.
- Add and display categories, edit them, and delete unused categories.
- Add, display, view, edit, publish, save as draft, and delete recipe posts.
- Upload JPG, PNG, and WEBP images (maximum 5 MB), with MIME/image validation and generated filenames.
- CSRF checks on state-changing forms and prepared statements for database operations.
- Recipe deletion requires browser confirmation. A category containing recipes cannot be deleted.

## Local setup with XAMPP

1. Copy the project folder into `C:\xampp\htdocs\food-recipes` (or another folder under `htdocs`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `food_recipes.sql`. The file creates and selects the `food_recipes` database, creates the two related tables, and inserts four categories and four published recipes.
5. Check `config/database.php`. The defaults are `localhost`, database `food_recipes`, username `root`, and an empty password. You can override them with `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.
6. Open `http://localhost/food-recipes/`.
7. Open the admin page at `http://localhost/food-recipes/auth/login.php`.

### Local classroom admin login

- Username: `admin`
- Password: `recipes123`

These are **local demonstration credentials only**. Change them using `FOOD_RECIPES_ADMIN_USER` and `FOOD_RECIPES_ADMIN_PASSWORD` environment variables before exposing the project to any network. Do not publish the admin area online with the demonstration password.

## Database design

The `food_recipes` database contains the two project tables required by the assignment:

- `categories`: category name, description, and timestamps.
- `posts`: recipe title, description, ingredients, instructions, image filename, category relationship, preparation/cooking time, servings, difficulty, publication status, views, and timestamps.

Relationship: one category has many recipe posts. `posts.category_id` references `categories.id`. The database uses InnoDB, utf8mb4, a foreign key, and indexes for the category and publication listing.

## Project structure

```text
food-recipes/
├── admin/
│   ├── categories/       # Add, list, edit, and delete unused categories
│   ├── recipes/          # Add, list, view, edit, and delete recipe posts
│   ├── inc/              # Admin header, sidebar, and footer
│   ├── comments/         # Legacy URL redirect to recipe management
│   ├── index.php         # Admin dashboard
│   └── logout.php
├── assets/css/style.css  # Public website theme
├── auth/                 # Admin login and logout
├── config/database.php   # PDO connection, CSRF, flash, and upload helpers
├── evidence/             # Evidence capture checklist
├── inc/                  # Public header and footer
├── uploads/              # Recipe images
├── food_recipes.sql       # Database schema and sample content
├── index.php              # Public recipe homepage
└── recipe.php               # Recipe details page
```

## Test checklist

- [ ] Import `food_recipes.sql` and verify that only `categories` and `posts` are created.
- [ ] Open the homepage and confirm that all four published sample recipes appear.
- [ ] Filter by category and search for a recipe or ingredient.
- [ ] Open a recipe details page and check ingredients and cooking instructions.
- [ ] Sign in to the admin dashboard.
- [ ] Add a category and confirm it appears in the category list.
- [ ] Add a recipe with an image and verify that it appears publicly when published.
- [ ] Save a recipe as a draft and verify that it does not appear on the public homepage.
- [ ] Edit a recipe and verify that the changes are saved.
- [ ] Delete a recipe after confirming the prompt.
- [ ] Try deleting a category that still contains a recipe; the application should block the deletion.
- [ ] Test the public and admin pages at desktop and mobile widths.

The repository can be syntax-checked with `php -l` on every PHP file. The live database and browser tests must be run locally in XAMPP.
