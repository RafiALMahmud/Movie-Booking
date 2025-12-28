# Online Movie Ticket Booking System - Documentation

## Overview
This system is a complete Movie Ticket Booking platform built with PHP (Native), MySQL, HTML, CSS, and Vanilla JavaScript. It supports three distinct user roles: **Viewer**, **Manager**, and **Admin**.

## Features & Roles

### 1. Viewer (User)
- **Features**: Browse movies, search/filter, view details, book tickets (select seats), dummy payment, view booking history, rate/review movies.
- **Access**: Public pages, User Dashboard.

### 2. Manager
- **Features**: Manage Theatres (add details, generate seating layout), Schedule Shows (Movie + Theatre + Time).
- **Access**: Manager Portal (`/manager`).

### 3. Admin
- **Features**: Global Statistics, Manage Movies (Add/Delete), Manage Shows (Approve/Cancel), View Users.
- **Access**: Admin Panel (`/admin`).

## Page-Wise Explanation

### Public / Authenticated Pages
- **Home Page (`index.php`)**: Landing page displaying "Now Showing" movies. Includes a search bar to filter movies by title. Accessible by everyone.
- **Registration Page (`register.php`)**: Allows new users to create an account. Defaults to 'Viewer' role.
- **Login Page (`login.php`)**: Secure login form. Redirects users to their specific dashboard based on role.
- **Movie Details Page (`user/movie.php`)**: detailed view of a movie, including synopsis, rating, cast (static), and list of active showtimes. Users can read/write reviews here.
- **Seat Selection Page (`user/booking.php`)**: Interactive grid layout representing the theatre. Users select available seats. Occupied seats are visually distinct.
- **Payment Page (`user/payment.php`)**: Order summary and dummy credit card form. Processes the booking transaction.
- **Confirmation Page (`user/confirmation.php`)**: Displays successful booking details.
- **Booking History Page (`user/history.php`)**: Lists all past and upcoming bookings for the logged-in user.

### Manager Portal (`/manager`)
- **Manager Dashboard (`index.php`)**: Overview of theatres and shows managed by the logged-in manager.
- **Theatres Management (`theatres.php`)**: List of owned theatres. Form to add new theatres.
- **Seat Management (`manage_seats.php`)**: Tool to generate seating layouts (Rows x Columns) for a specific theatre.
- **Show Management (`shows.php`)**: Schedule movies at specific theatres and times.

### Admin Panel (`/admin`)
- **Admin Dashboard (`index.php`)**: System-wide statistics (Total Users, Movies, Bookings).
- **Movie Management (`movies.php` / `add_movie.php`)**: CRUD operations for the master movie catalog.
- **Show Management (`shows.php`)**: View all scheduled shows across the platform. Ability to Cancel or Activate shows.

## Database Schema
The system uses a normalized MySQL database with the following tables:
- `users`: Stores login credentials and roles.
- `movies`: Master list of movies.
- `theatres`: Theatre details linked to Managers.
- `seats`: Generated individual seats for theatres.
- `shows`: Specific screenings linking Movie + Theatre.
- `bookings`: Reservation records.
- `booking_seats`: Link table for specific seats in a booking.
- `payments`: Transaction records.
- `reviews`: User ratings and comments.

## Setup Instructions
1. Import `database/database.sql` into your MySQL server.
2. Configure `config/db.php` with your DB credentials.
3. Serve the `movie-booking` directory via a PHP server (e.g., Apache/XAMPP).
4.  **Database Setup**:
    *   Create a database (e.g., `movie_booking`).
    *   Import **Schema**: Run `setup_db.php` OR import `database.sql` in phpMyAdmin.
    *   Import **Data**: Import `database_data.sql` in phpMyAdmin to restore movies, users, and shows.
    *   *Alternative*: Run `php setup_db.php` to set up the structure, then manually run the SQL in `database_data.sql`.

## 📦 Data Migration Guide
To move this project to another PC:
1.  **Export Data**: Run `php export_db.php`. This updates `database_data.sql` with your latest changes.
2.  **Commit & Push**: Push the project (including `database_data.sql` and `assets/images/`) to GitHub.
3.  **Clone & Restore**:
    *   Clone the repo on the new PC.
    *   Import `database.sql` (Structure).
    *   Import `database_data.sql` (Data).
    *   Your images are already in `assets/images/`!

## 🛠 Project Structure
- `admin/` - Admin features (Manage users, movies, shows).
- `assets/` - CSS, JS, and Images.
- `auth/` - Login/Logout logic.
- `config/` - Database connection.
- `includes/` - Header/Footer.
- `manager/` - Manager features (Seats, Theatres).
- `user/` - User booking flow.
- `database.sql` - Table structure.
- `database_data.sql` - Movie/User data dump.
