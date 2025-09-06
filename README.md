## Requirements

- PHP >= 8.x  
- Composer  
- Node.js & NPM  
- MySQL / MariaDB  

---

## Setup Instructions

1. **Clone the repository**

```
git clone https://github.com/nurazimzahurin/star-media-practical-test.git
cd star-media-practical-test
```

2. **Copy and configure environment file**

```
cp .env.example .env
```

3. **Set up the database**

- Create a MySQL database.  
- Update `.env` `DB_CONNECTION=mysql` with the database name, username, and password.

4. **Install PHP dependencies**

```
composer install
```

5. **Generate application key**

```
php artisan key:generate
```

6. **Run migrations**

```
php artisan migrate
```

7. **Run database seeders**

```
php artisan db:seed --class="UsersSeeder"
php artisan db:seed --class="ConsentVersionsSeeder"
```

8. **Install Node.js dependencies**

```
npm install
```

9. **Compile assets**

```
npm run dev
```

10. **Serve the application in a different terminal**

```
php artisan serve
```

- Open [http://localhost:8000](http://localhost:8000) in your browser.

---
