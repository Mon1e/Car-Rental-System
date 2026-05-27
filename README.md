# Car Rental System

A working PHP + MySQL Car Rental System with:

- User registration with password hashing
- Login authentication with PHP session handling
- Role-based access control: Admin and User
- Logout functionality
- Security measures against SQL injection, unsafe input, and unauthorized access
- MySQL database integration
- Clean Bootstrap-based user interface
- Organized source code and documentation

## Technology Used

- PHP 8+
- MySQL / MariaDB
- Bootstrap 5
- HTML, CSS
- XAMPP / Laragon / WAMP recommended for local testing

## Default Admin Account

After importing the database, register a normal account first, then manually change the role in phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your_email@example.com';
```

## How to Run

1. Install XAMPP.
2. Copy the `car_rental_system` folder into:

```text
C:\xampp\htdocs\
```

3. Start Apache and MySQL in XAMPP.
4. Open phpMyAdmin.
5. Create a database named:

```text
car_rental_db
```

6. Import:

```text
database/schema.sql
```

7. Open in browser:

```text
http://localhost/car_rental_system/
```

## Folder Structure

```text
car_rental_system/
├── admin/
│   ├── cars.php
│   ├── dashboard.php
│   └── rentals.php
├── assets/css/
│   └── style.css
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── register.php
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── user/
│   ├── cars.php
│   ├── dashboard.php
│   └── my_rentals.php
└── index.php
```

## Security Features Included

### Password Hashing

Passwords are stored using PHP's `password_hash()` and verified using `password_verify()`.

### SQL Injection Protection

All database queries use prepared statements through PDO.

### Session Handling

User login state is stored securely using PHP sessions.

### Role-Based Access

Admin pages require admin access. User pages require user login.

### Input Validation

Form inputs are validated and sanitized before being processed.

## Main User Flow

### User

1. Register account
2. Login
3. View available cars
4. Rent a car
5. View rental history
6. Logout

### Admin

1. Login
2. Add cars
3. View all cars
4. Update car availability
5. View rental records
6. Logout
