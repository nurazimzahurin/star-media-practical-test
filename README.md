## Requirements

- PHP >= 8.x  
- Composer  
- Node.js & NPM  
- MySQL / MariaDB  

---

## Setup Instructions

1. **Clone the repository**

git clone https://github.com/nurazimzahurin/star-media-practical-test.git
cd star-media-practical-test

2. **Install PHP dependencies**

composer install

3. **Copy and configure environment file**

cp .env.example .env  

- Update `.env` with your database credentials and other settings.

4. **Generate application key**

php artisan key:generate

5. **Set up the database**

- Create a MySQL database.  
- Update `.env` with the database name, username, and password.

6. **Run migrations**

php artisan migrate

7. **Install Node.js dependencies**

npm install

8. **Compile assets**

npm run dev 

9. **Serve the application**

php artisan serve  

- Open [http://localhost:8000](http://localhost:8000) in your browser.

---

9. **Run database seeders**

php artisan db:seed --class="UsersSeeder"
php artisan db:seed --class="ConsentVersionsSeeder"
