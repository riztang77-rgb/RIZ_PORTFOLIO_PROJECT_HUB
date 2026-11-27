RIZZ STORE E-COMMERCE - LARAGON

1. Extract folder rizz-store-laragon to C:\laragon\www\
2. Start Apache/Nginx + MySQL in Laragon.
3. Open phpMyAdmin and import database/database.sql.
4. Default database settings are root with empty password. Change config/config.php if yours differs.
5. Open http://rizz-store-laragon.test/ (or the URL shown by Laragon).

FEATURES
- Register account RIZZ STORE
- Login with password_hash/password_verify
- Temporary lock after 5 failed logins for 10 minutes
- Secure PHP session + HttpOnly/SameSite cookie
- CSRF token on POST requests
- Profile
- Order history stored in MySQL
- Checkout requires login
- Server-side product price validation
- Logout

NOTE: This is a local/demo ecommerce foundation. For production, add HTTPS, email verification, payment gateway verification, server-side inventory, backups, and stronger operational monitoring.
