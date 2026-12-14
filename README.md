<img width="1672" height="941" alt="careconnect" src="https://github.com/user-attachments/assets/7324ff0d-67f1-4f12-839c-8c46fef277da" />


## 🩺 CareConnect – Your Healthcare Appointment Platform

CareConnect is a PHP and MySQL-based healthcare appointment management web application designed to make accessing healthcare services easier and more convenient.

The platform connects patients with healthcare professionals through an online doctor directory and appointment booking system. Patients can discover doctors, explore medical specialties, view doctor profiles, and manage their appointments, while doctors and administrators have dedicated portals to manage their respective activities.

With separate interfaces for patients, doctors, and administrators, CareConnect provides a centralized solution for simplifying healthcare appointment management. 💙

## ✨ Key Features

### 🔎 Doctor Discovery
- Browse registered doctors and medical specialties.
- Explore doctor profiles and professional details.
- Find doctors based on their specialties.
- View available appointment times.

### 📅 Appointment Management
- Book appointments with available doctors.
- Select preferred appointment dates and time slots.
- View personal appointment history.
- Manage existing appointments through the patient portal.

### 👤 Patient Portal
- Register and create patient accounts.
- Securely sign in to the platform.
- View and update personal profile information.
- Access appointment history and booking details.

### 🩺 Doctor Portal
- Dedicated doctor login and dashboard.
- Manage doctor profile information.
- View scheduled appointments.
- Access relevant patient information.

### 🛠️ Administrator Dashboard
- Dedicated administrator login.
- Manage doctor accounts.
- Manage patient accounts.
- Oversee and manage appointments.
- Maintain platform information.

### ⭐ Testimonials
- View testimonials from patients.
- Submit new testimonials.
- Support testimonial image uploads.

### 📱 Responsive User Interface
- Consistent headers and footers.
- Shared styles and reusable components.
- Client-side JavaScript interactions.
- Separate styling for patient, doctor, and administrator interfaces.

## 🧰 Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Server-side development and application logic |
| MySQL / MariaDB | Relational database management |
| MySQLi | PHP database connectivity |
| HTML5 | Web page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Client-side interactions |
| Font Awesome | Interface icons |
| Boxicons | Additional UI icons |
| SweetAlert | Interactive alerts and notifications |

## 📋 Prerequisites

Before setting up CareConnect, ensure you have the following installed:

- PHP 7.4 or later.
- MySQL or MariaDB.
- PHP `mysqli` extension enabled.
- XAMPP, WAMP, MAMP, or another PHP-compatible web server.
- A modern web browser.

**Note:** The included SQL dump was exported from MariaDB. A newer PHP version is recommended for local development.

## 📁 Project Structure

CareConnect uses a modular PHP project structure that separates public pages, administrative functionality, doctor functionality, shared components, and frontend resources.

```text
CareConnect/
│
├── index.php                       # Home page
├── doctor.php                      # Browse doctors
├── speciality.php                  # Medical specialty listing
├── doctorsBySpeciality.php         # Filter doctors by specialty
├── doc_details.php                 # Doctor profile and details
│
├── appointment.php                 # Appointment booking
├── get_time_slots.php              # Retrieve available time slots
├── my_appointments.php             # Patient appointment management
│
├── profile.php                     # Patient profile
├── edit_patient.php                # Edit patient information
├── register.php                    # Patient registration
├── login.php                       # Patient login
├── search_result.php               # Doctor search results
│
├── about.php                        # About page
├── contact.php                      # Contact page
├── testimonial.php                  # View testimonials
├── add_testimonial.php              # Submit testimonials
│
├── adminPanel/                      # Administrator portal
│                                    # Admin authentication and management
│
├── doctorPanel/                     # Doctor portal
│                                    # Doctor authentication and management
│
├── components/                      # Shared application components
│                                    # Database connection and helpers
│                                    # Reusable headers and footer
│
├── css/                             # Application stylesheets
│                                    # Patient, doctor and admin styles
│
├── js/                              # Client-side JavaScript
│
├── assets/                          # Images, icons and static resources
│
├── uploaded_files/                  # Uploaded profile and testimonial images
│
├── careconnect.sql                  # Database schema and sample records
│
└── README.md                        # Project documentation
```

## 🚀 Getting Started

Follow these steps to set up and run CareConnect on your local machine.

### 1. Clone the Repository

```bash
git clone <repository-url>
cd CareConnect
```

### 2. Set Up the Database

Create a MySQL database named `careconnect`.

**Using MySQL command line:**

```bash
mysql -u root -p careconnect < careconnect.sql
```

**Alternatively, using phpMyAdmin:**

1. Start Apache and MySQL through XAMPP.
2. Open phpMyAdmin.
3. Create a database named `careconnect`.
4. Select the database.
5. Navigate to the **Import** tab.
6. Upload `careconnect.sql` and execute the import.

### 3. Configure the Database Connection

Open:

```text
components/connect.php
```

Update the database connection settings according to your local environment:

- Database host
- Database name
- Database username
- Database password

Ensure the credentials match your MySQL configuration.

> 🔐 **Important:** The current connection file contains environment-specific settings. Replace them with your own local credentials and never publish real database passwords in a public repository.

### 4. Run the Application

**Option A – PHP Development Server**

From the project root, execute:

```bash
php -S localhost:8000
```

Open the application in your browser:

```text
http://localhost:8000
```

**Option B – XAMPP**

1. Copy the CareConnect project into the `htdocs` directory.
2. Start Apache and MySQL.
3. Open your browser.
4. Navigate to:

```text
http://localhost/CareConnect/
```

## 🗃️ Database Overview

CareConnect uses MySQL/MariaDB for persistent application data.

The included `careconnect.sql` file contains the database schema and sample records required by the application.

The database supports the main application areas, including:

- 👤 Patient information and accounts.
- 🩺 Doctor profiles and information.
- 🏥 Medical specialties.
- 📅 Appointment records.
- 🛠️ Administrator accounts.

For a fresh installation, import the SQL dump into the database configured in `components/connect.php`.

Review the SQL dump and database structure before connecting the application to real patient information.

## 🔐 Security & Deployment

Security is especially important for applications that handle healthcare-related information.

Before deploying CareConnect, consider the following:

- 🔑 Store database credentials securely and avoid committing sensitive configuration files.
- 🛡️ Use prepared statements to protect database queries against SQL injection.
- 🔒 Implement secure password hashing and verification.
- 👤 Validate authentication and authorization for patient, doctor, and administrator roles.
- 🍪 Configure secure PHP session handling and session cookies.
- 🌐 Use HTTPS for public deployments.
- 📂 Validate uploaded files, file types, and file sizes.
- 🗄️ Configure regular database backups.
- 🔍 Review access permissions to protect patient information.
- ⚖️ Follow applicable healthcare data protection and privacy requirements.

**Important:** The repository does not include production-ready security guarantees. Review authentication, database access, file uploads, and authorization before using real patient data.

## 🚀 Future Enhancements

Potential improvements to expand CareConnect:

- 💳 Online appointment payments.
- 🔔 Automated appointment reminders.
- 📧 Email and SMS notifications.
- 📆 Advanced doctor availability management.
- 💬 Patient-doctor messaging.
- ⭐ Enhanced doctor rating and review system.
- 📊 Appointment analytics and reporting.
- 🏥 Medical history and patient record management.

## 📄 License

No license file is currently included in this repository. Add a `LICENSE` file if you intend to distribute the project under a specific open-source license.

---

<div align="center">

### 💙 Better Healthcare Starts with Better Connections.

**Find the right doctor. Book with confidence. Care without complications.**

Built with ❤️ using PHP, MySQL, HTML, CSS and JavaScript.

</div>
