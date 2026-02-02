Laravel Breeze Blog System (Admin + User + Public)

A simple blog workflow system built with Laravel + Breeze (auth) and Bootstrap UI.

Features
Admin Panel

Admin login (seeded)

View list of all submitted blogs

View full blog details

Update blog status using AJAX from the list page

Status values:

pending

published

rejected

Once published, blogs are visible on the Public Home page

User Panel

User login (seeded)

Submit blog (title, content, image)

View own blog list + status

Edit / Delete blog only when status is pending

Public Frontend

Home page shows all published blogs

Each blog has a detail page (title, content, image)


URLs / Routes
Public

Home (published blogs):
http://127.0.0.1:8000/

Blog detail:
http://127.0.0.1:8000/blogs/{id}

Auth

Login:
http://127.0.0.1:8000/login

Register:
http://127.0.0.1:8000/register

Dashboard:
http://127.0.0.1:8000/dashboard

Login Credentials (Seeded)
Admin

Email: admin@example.com

Password: Admin@12345

User

Email: user@example.com

Password: User@12345
