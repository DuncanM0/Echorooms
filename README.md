# EchoRooms

A web-based discussion forum built using PHP and MySQL. Users can register accounts, create topics under different categories, reply to posts, update their profiles, and search for other users.

## Features

- User registration and login (passwords hashed with `password_hash`)
- Create categories and discussion topics
- Reply to forum threads
- User profile customization (bio and avatar upload)
- Search for registered users
- Admin features to manage categories and topics

## Requirements

- Apache web server (XAMPP, WAMP, or similar)
- PHP 8.x
- MySQL / MariaDB

## Installation & Setup

1. **Database Setup**:
   Create a database named `echorooms` and import `EchoRooms.SQL`:
   ```sql
   CREATE DATABASE echorooms;
   ```
   ```bash
   mysql -u root -p echorooms < EchoRooms.SQL
   ```

2. **Configuration**:
   Check `PHP/connect.php` to ensure the database settings match your local server:
   ```php
   $server   = '127.0.0.1';
   $username = 'root';
   $password = '';
   $database = 'echorooms';
   ```

3. **Running the App**:
   Copy the project directory to your web server root (e.g. `C:\xampp\htdocs\Echorooms`) and open `http://localhost/Echorooms/PHP/index.php` in your browser.

## File Structure

- `PHP/` - Core PHP application pages (`index.php`, `topic.php`, `profile.php`, `signup.php`, etc.)
- `CSS/` - Stylesheet (`mainStyle.css`)
- `Images/` - UI images and user profile pictures
- `UI design/` - Project mockups and wireframes
- `EchoRooms.SQL` - SQL schema file
