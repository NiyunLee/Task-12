SECURE LOGIN SYSTEM (NiyunLee themed) - CS 305 / CIT 332 Task 12
===============================================
Name:        Aaron Ni
Student ID:  903053239 (MUID)

TEST CREDENTIALS
----------------
Username: student
Password: Password123

SETUP INSTRUCTIONS
------------------
1. Install XAMPP and start Apache and MySQL in the XAMPP Control Panel.
2. Copy this folder to C:\xampp\htdocs\login_project
   (or /opt/lampp/htdocs/login_project on Linux/Mac).
3. Create the database and test user. EITHER:
   a) Visit http://localhost/login_project/setup.php once (creates the
      user_auth database, users table, and the test user), then DELETE setup.php; OR
   b) Run setup.sql in phpMyAdmin (http://localhost/phpmyadmin) after pasting
      a hash generated with password_hash().
4. Open http://localhost/login_project/login.php and log in.

FILES
-----
login.php      Login form + authentication (MySQLi prepared statements,
               password_verify, session start, redirect)
dashboard.php  Protected pixel merch-store dashboard; shows "Welcome, [username]!", product cards, cart, Logout
logout.php     Destroys the session and redirects to login
db.php         Database connection settings
helpers.php    Loads pictures straight from disk so they always show
index.php      Opens the login page when you visit the folder
style.css      NiyunLee-themed styling (bonus)
logo.png       Channel logo (original)
logo_photo.png Profile picture used on the login page and store
banner.png     Pixel-art hero banner (plain cones, no stripes)
images/        Pixel-art product sprites (plush, pin, hoodie, tee, hat, tie, gloves, tarot print)
setup.php      One-time DB setup (delete after use)
setup.sql      Manual SQL alternative
demo/          Video demo

VIDEO DEMO
----------
See the demo/ folder. YouTube link (if applicable): ADD LINK HERE

REFLECTION
----------
This project taught me how a login system really works behind the scenes.
Before this, I didn't know passwords should never be stored as plain text.
Using password_hash() and password_verify() showed me how a site can check a
password without ever saving the real one. I also learned how PHP sessions
work: $_SESSION['username'] is what keeps a person logged in, and it's why
the dashboard can send away anyone who isn't.

The hardest part was setting everything up. I had to install XAMPP on my Mac,
get Apache and MySQL running, and put the files in the right htdocs folder.
I also named my database "users auth" with a space instead of "user_auth", so
the login couldn't connect until I fixed it. That showed me how one small
naming mistake can break the whole system. I made the dashboard a concept
merch store for my YouTube channel, NiyunLee, which made the project more fun.
