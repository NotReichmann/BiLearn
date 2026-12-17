# BiLearn

A learning app for students, built for the Web Programming course. Pick your major and semester, read course modules, track your progress, and review with flashcards.

**Stack:** Laravel 12, MySQL, Blade, Tailwind CSS, Alpine.js, Vite.

**Team:** Ricky Dwiputra, Marissa Angelina Santoso, Christian Darren Kumala.

## Run locally

Requirements: PHP 8.2+, Composer, Node.js, and MySQL (for example from XAMPP).

1. Install dependencies.

   ```
   composer install
   npm install
   ```

2. Create your environment file and app key.

   ```
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows `cmd`, use `copy .env.example .env`.

3. Create an empty MySQL database named `bilearn` (for example in phpMyAdmin). If your MySQL user or password differ from the defaults, set `DB_USERNAME` and `DB_PASSWORD` in `.env`.

4. Create the tables and load the sample courses.

   ```
   php artisan migrate --seed
   ```

5. Start the app (two terminals).

   ```
   npm run dev
   php artisan serve
   ```

   Then open http://127.0.0.1:8000.

To reset the database to the sample data, run `php artisan migrate:fresh --seed`.
