# Live Symptom Patient Priority Queue System

## 1. Project Overview

The Live Symptom Patient Priority Queue System is a web-based application designed to help healthcare facilities manage patients according to the urgency of their reported symptoms.

The system allows patients to register, log in, submit their symptoms and view their queue information. Healthcare staff can review patient reports, manage the patient queue and update treatment status. Administrators manage system users and oversee system activities.

The main aim of the system is to improve patient queue management, support timely attention to urgent cases and make patient information easier to manage.

## 2. Project Objectives

The objectives of the system are:

- To allow patients to register and access the system.
- To enable patients to report their symptoms online.
- To calculate urgency scores based on predefined symptom weights.
- To classify patients into Low, Medium, High and Critical priority levels.
- To help healthcare staff manage and monitor the patient queue.
- To allow staff to update patient treatment status.
- To provide administrators with system management functions.

## 3. Technologies Used

The system was developed using the following technologies:

| Technology | Purpose |
|---|---|
| HTML | Creating web page structures |
| CSS | Designing and styling the interface |
| JavaScript | Adding interactive functionality |
| PHP | Handling application logic and processing |
| MySQL | Storing and managing system data |
| WAMP Server | Providing the local development environment |
| Visual Studio Code | Writing and editing source code |
| phpMyAdmin | Managing the MySQL database |

## 4. Main System Modules

### Patient Module
- Patient registration and login.
- Reporting symptoms.
- Viewing queue information.
- Viewing patient-related information.

### Healthcare Staff Module
- Viewing reported symptoms.
- Reviewing patient information.
- Managing the patient queue.
- Updating treatment status.

### Administrator Module
- Managing system users.
- Managing administrative activities.
- Monitoring system information.

## 5. Priority Classification

The system uses predefined symptom weights to calculate an urgency score and assign a priority level.

The priority categories are:

- **Critical:** Requires immediate professional attention.
- **High:** Requires urgent attention.
- **Medium:** Requires attention but is less urgent.
- **Low:** Requires routine attention.

The priority score supports queue management and is not a medical diagnosis. Healthcare professionals remain responsible for assessing patients and making clinical decisions.

## 6. System Requirements

To run the application, the following are required:

- Windows computer.
- WAMP Server.
- PHP.
- MySQL database.
- Web browser such as Google Chrome.
- Visual Studio Code (optional, for editing the source code).

## 7. Installation and Setup

### Step 1: Install WAMP Server
Download and install WAMP Server on the computer.

Start WAMP and ensure that Apache and MySQL services are running.

### Step 2: Copy the Project Folder
Copy the `php_project` folder into the WAMP `www` directory.

The folder location should be:

`C:\wamp64\www\php_project`

### Step 3: Create the Database
1. Open a web browser.
2. Visit `http://localhost/phpmyadmin`.
3. Create a database named `live_symptom_priority_queue`.

### Step 4: Import the Database
1. Select the newly created database.
2. Click the Import tab.
3. Choose the supplied `.sql` database backup.
4. Click Import or Go to complete the process.

### Step 5: Configure the Database Connection
Open:

`includes/db.php`

Update the database connection details to match the local MySQL configuration.

### Step 6: Run the Application
Open a browser and visit:

`http://localhost/php_project/`

Use the available login and registration pages to access the system.

## 8. Database

The application uses MySQL to store and manage