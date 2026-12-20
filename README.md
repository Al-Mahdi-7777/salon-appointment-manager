# Salon Appointment Manager 💇‍♀️

Booking system for salons in Tirana / Albania.

## Features (to build)
- [ ] Client books appointment (service, date, time)
- [ ] Admin sees all appointments
- [ ] Admin accepts / rejects appointment
- [ ] Services management (add/edit/delete)
- [ ] No double-booking same time

## Database Design
- users (id, name, email, password, role: admin/client)
- services (id, name, price, duration_minutes)
- appointments (id, user_id, service_id, date, time, status: pending/accepted/rejected)

## Tech
Laravel, MySQL, PHP, HTML/CSS
