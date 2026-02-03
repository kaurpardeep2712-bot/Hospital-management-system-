# Hospital Management System (HMS)

## Final Year MCA Project

---

## 1. Project Overview

The **Hospital Management System (HMS)** is a web-based application developed as a **Final Year MCA Project**. The main purpose of this system is to computerize and automate the day-to-day operations of a hospital such as **patient management, doctor management, appointment booking, and administrative control**.

This system reduces manual paperwork, improves data accuracy, and provides quick access to hospital records through a centralized platform. It is designed to be user-friendly and efficient for **Admin, Doctors, and Patients**.

---

## 2. Objectives of the Project

* To manage patient and doctor records digitally
* To provide an online appointment booking system
* To maintain secure login for different users
* To reduce manual work and human errors
* To provide quick access to hospital information
* To improve overall hospital workflow efficiency

---

## 3. Scope of the Project

The Hospital Management System supports the following modules:

* **Admin Module** – Manage doctors, patients, and system data
* **Doctor Module** – View appointments and patient details
* **Patient Module** – Register, login, book appointments, and view details
* **Appointment Management** – Online appointment booking and viewing
* **Authentication System** – Secure login and logout functionality

This project is suitable for small to medium-scale hospitals and clinics.

---

## 4. Technology Stack Used

### Frontend

* HTML
* CSS
* JavaScript
* Bootstrap (optional for UI design)

### Backend

* PHP

### Database

* MySQL

### Server

* Apache Server (XAMPP / WAMP)

### Tools

* Visual Studio Code
* XAMPP Control Panel
* Web Browser (Chrome / Edge)

---

## 5. Project Structure Explanation

The project follows a well-organized folder structure:

```
HOSPITAL/
│
├── admin/              # Admin-related files and dashboards
├── assets/             # Images, icons, and static resources
├── component/          # Reusable PHP components (header, footer, etc.)
├── config/             # Configuration files (database connection)
├── css/                # Stylesheets
├── database/           # Database SQL files
├── uploads/             # Uploaded files (images, reports)
│
├── about.php            # About hospital page
├── allappoint.php       # View all appointments
├── bookappoint.php      # Appointment booking page
├── check_doctor_dashboard.php   # Doctor dashboard validation
├── check_patient_dashboard.php  # Patient dashboard validation
├── contact.php          # Contact page
├── delete_doctor_dashboard.php  # Delete doctor record
├── delete_patient_dashboard.php # Delete patient record
├── doctor_dashboard.php         # Doctor dashboard
├── doctor_detail.php            # Doctor details page
├── doctorlogin.php              # Doctor login page
├── edit_doctor_dashboard.php    # Edit doctor details
├── edit_patient.php             # Edit patient details
├── index.php                    # Home page
├── logout.php                   # Logout functionality
├── patient_dashboard.php        # Patient dashboard
├── patient_detail.php           # Patient details page
├── patientlogin.php             # Patient login page
├── patientregister.php          # Patient registration page
├── service.php                  # Hospital services page
```

---

## 6. User Modules Description

### 6.1 Admin Module

* Admin login
* Manage doctors (add, edit, delete)
* Manage patients
* View all appointments
* Maintain system data

### 6.2 Doctor Module

* Secure doctor login
* View assigned appointments
* View patient details
* Manage doctor profile

### 6.3 Patient Module

* Patient registration
* Patient login
* Book appointments
* View appointment history
* View personal details

---

## 7. Database Design

The database is designed using MySQL and includes tables such as:

* **admin**
* **doctor**
* **patient**
* **appointment**

Each table is connected using primary and foreign keys to ensure data consistency and integrity.

---

## 8. Features of the System

* Secure authentication system
* Role-based access control
* Online appointment booking
* Easy data management
* Responsive and user-friendly interface
* Centralized database system

---

## 9. Advantages of the System

* Saves time and effort
* Reduces paperwork
* Improves data accuracy
* Easy access to information
* Enhances hospital efficiency

---

## 10. Limitations

* Internet connection required
* Limited to basic hospital operations
* Not integrated with advanced medical equipment

---

## 11. Future Enhancements

* Medical report uploads
* Role-based analytics dashboard
* Mobile application support

---

## 12. How to Run the Project

1. Install **XAMPP/WAMP** server
2. Copy the project folder into `htdocs`
3. Start **Apache** and **MySQL**
4. Import the database from the `database` folder
5. Open browser and run:

   ```
   http://localhost/HOSPITAL/
   ```

---

## 13. Conclusion

The Hospital Management System is a complete web-based solution designed to automate hospital operations efficiently. This project demonstrates the practical use of **PHP and MySQL** for real-world applications and fulfills the requirements of a **Final Year MCA Project**.

---

## 14. Developer Details

**Project Title:** Hospital Management System
**Course:** Master of Computer Applications (MCA)
**Project Type:** Final Year Project
**Author Name**: Pardeep Kaur
*Email*: kaurpardeep2712@gmail.com
*LinkedIn*: www.linkedin.com/in/pardeep-devgan-508013347
---

*This project is developed for academic purposes.*
