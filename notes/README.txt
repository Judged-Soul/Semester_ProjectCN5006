CN5006 Part A - Municipal Library of Athens
============================================

HOW TO RUN IT WITH LARAGON (WINDOWS)
------------------------------------
1. Open Laragon and click "Start All" (Apache and MySQL must be running).

2. Copy the "prototype" folder into C:\laragon\www\
   You must end up with this file:  C:\laragon\www\prototype\index.php
   (not C:\laragon\www\CN5006_PartA\prototype\index.php)

3. Import the database (only once, but it is safe to run it again):
   - Click "Database" in Laragon. HeidiSQL opens; click "Open" to connect.
   - Menu File > Run SQL file... and choose
     C:\laragon\www\prototype\database\cn5006_library.sql
   - Press F5 in HeidiSQL: the database "cn5006_library" appears on the left.
   (With phpMyAdmin instead: Import > choose the same file > Import/Go.)

4. Open http://localhost/prototype/ in the browser.

If your MySQL "root" user has a password, write it in
prototype\includes\config.php (DB_PASS).
The map needs an internet connection (Leaflet and the map tiles load online).


ACCOUNTS FOR TESTING
--------------------
Member:     member@example.com     password: Member123
Librarian:  librarian@example.com  password: Librarian123

Registration codes:  Members MEMB2026,  Librarians LIBR2026

To see "Forbidden Action": log in as the member and open
http://localhost/prototype/librarian_books.php


WHAT IS WHERE
-------------
prototype/index.php        public page (info, pictures, map, login/register)
prototype/register.php     registration form
prototype/login.php        login form
prototype/logout.php       logout (destroys the session)
prototype/dashboard.php    common dashboard, menu depends on the role
prototype/member_*.php     member menu pages (placeholders for Part B)
prototype/librarian_*.php  librarian menu pages (placeholders for Part B)
prototype/classes/         Database, User and Auth classes
prototype/includes/        settings, shared header/footer and page templates
prototype/css/             stylesheet (responsive)
prototype/js/              form validation and map code
prototype/pictures/        images of the public page
prototype/database/        SQL export of the database
notes/er_diagram.png       ER diagram of the database
