# TAU-SEN 305 Holiday Practical: Multi-User Blog Platform

**Full name:** Temidayo Marvelous Omoniyi
**Matric number:** 24/10MSS061
**PHP version:** 8.4.28
**Laravel version:** 13.49.0

## Features
- Blog with categories, comments, search, filter and pagination
- Users manage their own posts and comments
- REST API under `/api/v1` with JWT authentication
- Feature tests for JWT and protected routes

## Setup
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan jwt:secret`
5. `touch database/database.sqlite`
6. `php artisan migrate --seed`
7. `php artisan serve`

Demo login: `demo@example.com` / `password`

Run tests with `php artisan test`. The API collection is in `docs/api_collection.json`.

## Screenshots

![Web screenshot 1](screenshots/IMG_1340.png)

![Web screenshot 2](screenshots/IMG_1341.png)

![Web screenshot 3](screenshots/IMG_1342.png)

![Web screenshot 4](screenshots/IMG_1343.png)

![Web screenshot 5](screenshots/IMG_1344.png)

![Web screenshot 6](screenshots/IMG_1345.png)

## How to verify

1. `git clone https://github.com/Marvelous-code260/tau-sen305-holiday-2410mss061`
2. `cd tau-sen305-holiday-2410mss061`
3. `composer install`
4. `cp .env.example .env`
5. `php artisan key:generate`
6. `php artisan jwt:secret`
7. `touch database/database.sqlite`
8. `php artisan migrate --seed`
9. `php artisan test` (all tests should pass)
10. `php artisan serve`, then send the login request from `docs/api_collection.json` to `http://127.0.0.1:8000/api/v1/auth/login` with `demo@example.com` and `password`.
