# Online Food Ordering System - Role 3 Delivery Agent

This project contains the Delivery Agent part of the food ordering system.
It uses plain PHP, MySQL, mysqli prepared statements, PHP sessions, and a
small MVC folder structure.

## How to run in XAMPP

1. Copy this folder into `xampp/htdocs/jui`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open phpMyAdmin and import `database.sql`.
4. Update database settings in `config/database.php` if needed.
5. Visit `http://localhost/jui/`.

## Demo account

Email: `agent@example.com`

Password: `password`

The demo account is already approved, so it can log in. New registrations are
saved as pending until an admin approves them.

## Role covered

Only Role 3, Delivery Agent, is implemented here. The database includes the
shared tables so the project can connect with the other group members' work.



## If demo order data does not update

If you already imported `database.sql`, changing that file will not automatically change the running MySQL database.
After that, refresh `http://localhost/jui/index.php?route=available`.

Available orders are shown only when:
- `orders.status = 'ready'`
- `orders.agent_id IS NULL`

So if an order has already been accepted, it will not appear on the Available Deliveries page until it is reset to ready and `agent_id` is set to NULL.
