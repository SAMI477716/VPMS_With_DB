# Hawassa University Vehicle Parking Management System (VPMS)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

An interactive, web-based database management system designed to streamline vehicle entry, exit tracking, parking slot allocations, and security authorization within Hawassa University campus grounds.

---

## 📌 Project Overview

Managing campus vehicle traffic manually can lead to congestion, security loopholes, and inefficient space utilization. The **Hawassa University Vehicle Parking Management System (VPMS)** automates the entire lifecycle of parking management. Developed as a full-stack Internet Programming (IP) project, VPMS provides role-based access control for administrative oversight and security guard operation.

---

## ✨ Key Features

* **🔑 Role-Based Authentication:** Secure login system differentiating system administrators, campus security personnel, and registered vehicle owners.
* **🚗 Real-Time Vehicle Entry & Exit Tracking:** Instant recording of vehicle arrival and departure timestamps with automated duration tracking.
* **🅿️ Slot Management:** Live monitoring of occupied vs. available parking slots across various campus parking zones.
* **📋 License Plate Validation:** Input validation rules ensuring correct vehicle identification formats upon registration and entry.
* **📊 Reporting & Analytics:** Comprehensive administrative dashboard displaying daily traffic logs, peak parking hours, and spatial usage metrics.
* **🛡️ Session Security:** Persistent user session management with server-side validation to prevent unauthorized access.

---

## 🛠️ Tech Stack & System Architecture

* **Frontend:** HTML5, CSS3, JavaScript (DOM Manipulation & Form Validation)
* **Backend:** PHP (Native / Modular Architecture)
* **Database:** MySQL (Relational Schema with Referential Integrity)
* **Environment:** Apache / XAMPP / WAMP Server

---

## 🌐 Live Demo & Testing

You can explore and test the system through either the live hosted URL or locally:

* **🚀 Deployed Live Application:** [https://vpms-hawassa.infinityfreeapp.com/](https://vpms-hawassa.infinityfreeapp.com/)
* **💻 Local Access URL:** `http://localhost/VPMS_With_DB/index.php`

> **Note:** You can create a new user account directly on the landing page to log in, test the features, and explore the vehicle registration and parking dashboard!
---

## Docker Support

This project includes Docker containerization files for a portable PHP/MySQL development environment.

### Included files

* `Dockerfile`
* `docker-compose.yml`

### Architecture

* **web**: PHP 8 + Apache
* **db**: MySQL 8

The application was prepared for containerized deployment using Docker Compose service networking.


## 📂 Project Structure

```text
VPMS_WITH_DB/
├── includes/
│   ├── db_connect.php        # Database connection configuration
│   ├── delete_vehicle.php    # Backend script for vehicle record deletion
│   ├── login_handler.php     # User login logic and authentication
│   ├── logout.php            # Session destroy and logout redirect
│   ├── register_handler.php  # User registration backend handler
│   ├── register_vehicle.php  # Vehicle registration backend handler
│   └── setup_db.php          # Database setup and schema initialization script
├── partials/
│   ├── about.html            # About page UI component
│   ├── announcements.html    # Campus announcements view
│   ├── contact.html          # Contact info and feedback form
│   ├── home.html             # Main dashboard homepage template
│   ├── login.html            # User login interface
│   ├── map.html              # Interactive campus parking map
│   ├── overview.html         # System features and status overview
│   ├── register.html         # User account registration UI
│   └── rules.html            # Campus parking rules and policies
├── Home.jpg                  # Homepage background asset
├── Rule_image.jpg            # Rules section image asset
├── S-O.jpg                   # System layout image asset
├── index.php                 # Application entry point and router
├── main.js                   # Client-side JavaScript & DOM interaction
├── styles.css                # Global stylesheet for application UI
├── user-dash.php             # User management dashboard
└── README.md                 # Project documentation
