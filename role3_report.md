# Role 3 Report - Delivery Agent

## Student Role

My assigned role is Delivery Agent. This part of the system allows a delivery
agent to manage availability, accept ready orders, update delivery progress,
and view delivery earnings and performance.

## Features Completed

1. Delivery agent registration with name, email, phone, password, and vehicle type.
2. Login for approved delivery agents only.
3. Role-based access control for delivery-agent pages.
4. Profile update with name, phone, vehicle type, current location, and profile picture.
5. Online/offline availability toggle.
6. Available delivery list showing ready orders that are not assigned to any agent.
7. Accept delivery assignment.
8. Decline accepted delivery before pickup, which returns the order to the available list.
9. Current delivery page with restaurant address, customer delivery address, order items, payment method, and instructions.
10. Delivery status update flow: Picked Up, On The Way, Delivered.
11. Delivery history with date, restaurant, customer area, and earning.
12. Earnings summary for today, this week, this month, and all time.
13. Performance statistics showing completed deliveries, average delivery time, and complaints.
14. AJAX notification when a new delivery assignment is available while the agent is online.
15. AJAX status update so the delivery status changes without reloading the page.

## AJAX Work

I used AJAX in three places:

- `api_check_assignments` checks for available ready orders every 10 seconds.
- `api_toggle_online` changes the agent online/offline status.
- `api_update_delivery_status` updates the current delivery status.

The JavaScript code is in `public/assets/js/agent.js`.

## Database Work

The database script is `database.sql`. It creates the shared project tables and
adds only the demo data needed to test the delivery-agent role.

Demo login:

- Email: `agent@example.com`
- Password: `password`

## MVC Structure

- Controllers are in `app/Controllers`.
- Models are in `app/Models`.
- Views are in `app/Views`.
- Database configuration is in `config/database.php`.

All PHP database operations use mysqli prepared statements.

