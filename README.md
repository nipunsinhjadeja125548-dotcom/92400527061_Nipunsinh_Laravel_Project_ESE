# Discount Coupon Management System (Laravel 10)

## Run karva mate (Laragon)
1. phpMyAdmin ma database banavo: `discount_coupon_db`
2. Project folder ma terminal kholo:
   ```
   composer install
   php artisan migrate --seed
   php artisan serve
   ```
3. Browser: http://127.0.0.1:8000

(`.env` ma APP_KEY ane database settings pehla thi set chhe. Jo Laragon ma MySQL password hoy to `.env` ma DB_PASSWORD badlo.)

## Demo Login
- Admin: admin@example.com / admin123
- User : user@example.com / user12345

## Advanced version
- Custom CSS: `public/css/app.css`, JS: `public/js/app.js` (Vite/npm ni jarur nathi)
- Dark mode, sidebar layout, ticket-style coupon cards, validity ring, live preview, sort, CSV export
