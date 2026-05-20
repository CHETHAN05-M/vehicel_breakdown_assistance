# Vehicle Breakdown Assistance Management System (VBAMS)

VBAMS is a three‑tier PHP web application that enables users to request vehicle‑breakdown assistance and provides admin and driver portals to manage, assign, and track those requests.

## Table of Contents
- [Demo](#demo)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation & Setup](#installation--setup)
- [Database](#database)
- [Project Structure](#project-structure)
- [Usage](#usage)
- [Contributing](#contributing)
- [License](#license)

## Demo
Running the application locally (via XAMPP) can be accessed at:

http://localhost/vehicleassitancems/

## Features
- **User Portal** – Submit a breakdown request, view request status, and rate completed services.  
- **Driver Portal** – View assigned jobs, update progress, and mark jobs as completed.  
- **Admin Portal** – Approve/reject requests, assign drivers, and view overall system statistics.  
- **Role‑based Authentication** – Separate session keys for Admin, Driver, and User.  
- **Secure DB Access** – PDO with prepared statements to prevent SQL injection.  
- **Responsive UI** – Built with Bootstrap, jQuery and custom CSS/JS.  

## Tech Stack
| Layer | Technology |
|-------|------------|
| Backend | PHP 7.2 (XAMPP) |
| Database | MySQL / MariaDB |
| Front‑end | HTML5, CSS3, Bootstrap, jQuery |
| Version Control | Git + GitHub |

## Installation & Setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/CHETHAN05-M/vehicel_breakdown_assistance.git
   cd vehicel_breakdown_assistance

Set up XAMPP

Install XAMPP (Apache + MySQL) if you haven't already.
Place the project folder inside C:\xampp\htdocs\.
Create the database

Open phpMyAdmin (http://localhost/phpmyadmin) and create a new database, e.g., vehicle_assistance.
Import the SQL files located in the repository:
vehassitancemsdb.sql
Any additional schema files (FINAL_DATABASE_SETUP.sql, *.sql in the root).
Configure DB connection

Edit includes/dbconnection.php (or user/includes/dbconnection.php) and update the credentials if your MySQL username/password differ from the default:

php
$dbh = new PDO('mysql:host=localhost;dbname=vehicle_assistance', 'root', '');
Start the server

Launch XAMPP → Start Apache and MySQL.
Open your browser and navigate to http://localhost/vehicleassitancems/.
Database
Key tables:

Table	Purpose
tbladmin	Admin user data
tbluser	Regular user data
tbldriver	Driver information
tblbook	Breakdown request workflow (Status, AssignTo, etc.)
The request status flow is: NULL (new) → Approved → On The Way → Completed / Rejected.

Project Structure
vehicleassitancems/
├─ .github/
│   └─ copilot-instructions.md
├─ includes/
│   ├─ dbconnection.php
│   ├─ header.php
│   └─ footer.php
├─ user/
│   ├─ dashboard.php
│   ├─ booking-request.php
│   └─ ... (driver‑specific pages)
├─ admin/
│   └─ ... (admin pages)
├─ assets/   (images, fonts, etc.)
├─ css/
│   └─ style.css
├─ js/
│   └─ *.js (bootstrap, custom scripts)
├─ index.php
├─ .gitignore
└─ README.md   ← this file
Usage
Sign‑up / Login – Users, drivers, and admins each have dedicated login pages.
Submit Request – Users fill a simple form; the request is stored in tblbook.
Assign Driver – Admin selects an available driver; the driver sees the job in their dashboard.
Update Status – Drivers update the request’s status; users can view real‑time progress.
Rate Service – After completion, users can submit a rating.
Contributing
Contributions are welcome! Please follow these steps:

Fork the repository.
Create a feature branch (git checkout -b feature/your-feature).
Commit your changes with clear messages.
Push to your fork and open a Pull Request.
Ensure code follows the existing coding style and passes any linting.
License
This project is open‑source and available under the MIT License. See the LICENSE file for details.

Feel free to open an issue for bugs, feature requests, or any questions about setup.

Copy the entire content above into a new `README.md` file at the root of your repository, commit, and push. Your GitHub project will now have a comprehensive, polished README
7:09 AM


