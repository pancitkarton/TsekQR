# TsekQR test readme

## Overview

<p>
  A web-based campus vehicle registration and monitoring system that uses QR codes
  and a two-layer Finite State Machine (FSM) to help verify vehicles and drivers
  at the campus entrance.
</p>

The system allows administrators to approve vehicle registrations, security officers to verify vehicles and authorized drivers, and registered users to manage their vehicle information.

### Core rules

- Vehicles have two statuses: **Active** and **Inactive**.
- Drivers have three statuses: **Active**, **Inactive**, and **Suspended**.
- One vehicle can have multiple authorized drivers.
- Suspending one driver does not suspend the vehicle or other active drivers.
- QR codes identify vehicles, not individual drivers.
- Guards visually compare the driver with the displayed information.
- The system does not use automated AI face recognition.

## Technology stack

![Laravel](https://img.shields.io/badge/Laravel-pink)
![Laravel](https://img.shields.io/badge/Laravel-13.17-FF2D20?logo=laravel&logoColor=white)

| Technology | Purpose |
|---|---|
| Laravel 13.17 | Main web application framework |
| PHP 8.5.12 | Backend programming language |
| Livewire 4.1 | Interactive frontend components |
| Blade | Server-rendered view templates |
| Tailwind CSS 4 | User interface styling |
| Microsoft SQL Server Express | Database management system |
| Eloquent ORM | Database models and relationships |
| QR code generation | Vehicle identification and verification |
| PHPUnit/Pest | Automated testing |
| Git and GitHub | Version control and team collaboration |
