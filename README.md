# 🩺 CareConnect – Your Healthcare Appointment Platform

CareConnect is a PHP and MySQL web application that helps patients find doctors and book appointments online. It provides separate patient, doctor, and administrator experiences for managing healthcare appointments and directory information.

Patients can explore doctors by specialty, view profiles and availability, and manage their appointments. Doctors can review their schedules and patient information, while administrators manage the platform through a dedicated dashboard.

## ✨ Features

- 🔎 **Find a doctor** – Browse doctors and specialties, view doctor details, and explore available appointment times.
- 📅 **Appointment booking** – Signed-in patients can select an available date and time and submit an appointment request.
- 👤 **Patient accounts** – Register, sign in, edit profile details, and review appointment history.
- 🩺 **Doctor portal** – Doctors can manage their profile, view appointments, and access patient information.
- 🛠️ **Admin panel** – Administrators can manage doctor and patient accounts and oversee appointments.
- ⭐ **Testimonials** – View testimonials and submit new ones.
- 📱 **Responsive pages** – Shared headers, footers, styles, and client-side scripts support the site’s public pages and dashboards.

## 🧰 Built With

- **PHP** – Server-rendered pages and application logic
- **MySQL/MariaDB** – Persistent data storage through MySQLi
- **HTML, CSS, and JavaScript** – User interface and browser interactions
- **Font Awesome, Boxicons, SweetAlert** – UI icons and alerts loaded by the pages

## 📋 Requirements

- PHP 7.4 or later with the `mysqli` extension enabled
- MySQL or MariaDB
- A local PHP development server, XAMPP, WAMP, MAMP, or another PHP-capable web server

The included SQL dump was exported from MariaDB. A newer PHP version is recommended for local development.

## 📁 Project Structure

```text
CareConnect/
├── index.php                    # Home page
├── doctor.php                   # Browse doctors
├── speciality.php               # Specialty listing
├── doctorsBySpeciality.php      # Doctors filtered by specialty
├── doc_details.php              # Doctor profile/details
├── appointment.php              # Appointment booking
├── get_time_slots.php           # Available appointment time slots
├── my_appointments.php          # Patient appointment history/actions
├── profile.php                  # Patient profile
├── edit_patient.php             # Edit patient information
├── register.php                 # Patient registration
├── login.php                    # Patient login
├── search_result.php            # Doctor search results
├── about.php                    # About page
├── contact.php                  # Contact page
├── testimonial.php              # Testimonials
├── add_testimonial.php          # Submit a testimonial
├── adminPanel/                  # Administrator login and management pages
├── doctorPanel/                 # Doctor login and management pages
├── components/                  # Shared headers, footer, DB connection, helpers
├── css/                         # Patient, doctor, and admin stylesheets
├── js/                          # Browser-side scripts
├── assets/                      # Static images and icons
├── uploaded_files/              # Uploaded profile and testimonial images
└── careconnect.sql              # Database schema and sample records
```

## 🚀 Getting Started

### 1. Get the source

```bash
git clone <repository-url>
cd CareConnect
```

### 2. Create the database

Create a database named `careconnect`, then import the included SQL dump:

```bash
mysql -u root -p careconnect < careconnect.sql
```

Alternatively, create the database in phpMyAdmin and use **Import** to load `careconnect.sql`.

### 3. Configure the database connection

Update `components/connect.php` with the local database host, database name, username, and password for your environment. The current connection file contains environment-specific settings; replace them with your own local configuration and do not publish real database credentials.

### 4. Run the website

From the project root, start PHP’s built-in development server:

```bash
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) in your browser. If you use XAMPP/WAMP/MAMP, put the project in that server’s document root and open the corresponding local URL.

## 🗃️ Database

The SQL dump creates the tables used by the application, including patients, doctors, specialties, appointments, and administrators, along with sample records. Review the dump before using it with real data. For a fresh local database, import `careconnect.sql` into the database configured in `components/connect.php`.

## 🔐 Security Notes

- Configure database credentials for your own environment and keep them out of public source control.
- The connection settings currently live in `components/connect.php`; consider moving secrets to environment variables and excluding local configuration from version control.
- Use HTTPS and secure session cookie settings when deploying publicly.
- Review the SQL dump and replace or remove sample account data before using a production database.

## 📄 License

No license file is included in this repository. Add a `LICENSE` file if you plan to distribute the project under a specific license.
