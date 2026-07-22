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

## 📂 Database & System Structure

```text
vpms/
├── assets/
│   ├── css/          # Custom styling and responsive layouts
│   └── js/           # Client-side validation scripts
├── config/
│   └── db.php        # MySQL database connection configuration
├── includes/
│   ├── header.php    # Shared navigation bar
│   └── footer.php    # Shared page footer
├── pages/
│   ├── dashboard.php # Admin/Operator dashboard
│   ├── entry.php     # Vehicle entry logging form
│   ├── exit.php      # Vehicle exit handling & fee/time calculation
│   └── slots.php     # Real-time slot allocation map
├── index.php         # User authentication & portal landing page
└── vpms_db.sql       # Database schema export file
