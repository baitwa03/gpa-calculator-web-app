 +---------------------------------------+
              |         Presentation Layer            |
              |  (HTML5, CSS3, Bootstrap 5 Theme)    |
              +-------------------+-------------------+
                                  |
                       Interactive UI Controls
                                  |
                                  v
              +---------------------------------------+
              |          Client-Side Engine           |
              |          (JavaScript & jQuery)        |
              +-------------------+-------------------+
                                  |
                     Asynchronous Data Submissions
                                  |
                                  v
              +---------------------------------------+
              |           Server-Side Engine          |
              |         (PHP Core Handling & Session) |
              +-------------------+-------------------+
                                  |
                       Prepared MySQL Queries
                                  |
                                  v
              +---------------------------------------+
              |        Persistent Data Store          |
              |         (MySQL Relational Tables)     |
              +---------------------------------------+

### 1. Presentation Layer (`HTML5`, `CSS3`, `Bootstrap 5`)
* **Responsive Layout Grid:** Renders seamlessly across cellular viewports, tablets, and desktop workstations using Bootstrap 5's fluid structural components.
* **Professional Typography & Aesthetics:** Implements a modern **Deep Slate & Charcoal UI Theme** with crisp visual borders, high contrast elements, and customized typography.

### 2. Client-Side Processing Engine (`JavaScript` & `jQuery`)
* **Live Media Input Stream:** Utilizes the JavaScript `FileReader` API to instantly ingest file streams, providing immediate on-screen rendering of student photo identification files before they are pushed to the server.
* **Instantaneous Math Engine:** Intercepts input modifications across marks and credits fields using jQuery events, calculating weighted cumulative metrics in real-time.

### 3. Server-Side Execution Bridge (`PHP`)
* **Secure Authentication Engine:** Guards private dashboards via native PHP native token tracking (`session_start()`).
* **Input Isolation & Escaping:** Standardizes validation protocols by wrapping data inputs through SQL injection defense functions (`mysqli_real_escape_string`).
* **Cryptographic Hashing:** Secures raw credentials by routing passwords through industrial-grade **BCRYPT** hashing pipelines (`password_hash`).

### 4. Relational Storage Layer (`MySQL`)
* **Referential Data Integrity:** Employs a primary/foreign key structure linking independent academic modules directly back to individual verified student records.
* **Automated Data Maintenance:** Implements an `ON DELETE CASCADE` constraint on relational links, executing clean table maintenance and removing orphan records automatically.

---

## 📂 Project Directory Structure

```text
gpa_app/
│
├── uploads/               # Storage directory for student identification profile images
│   └── default.png        # Default system avatar canvas placeholder
│
├── database.sql           # Complete relational MySQL schema definition script
├── db.php                 # Core MySQLi database environment connection configuration
├── style.css              # Custom Deep Slate professional theme stylesheet definitions
├── register.php           # Onboarding form controller with live file image upload previews
├── login.php              # Security gateway and session token provision handler
├── dashboard.php          # Main execution grid, CRUD visual table, and GPA math engine
└── logout.php             # Explicit session terminal controller and resource cleanup
💾 Database Schema BlueprintThe system maps data configurations across two linked tables to guarantee atomic persistence:SQLCREATE DATABASE IF NOT EXISTS gpa_calculator;
USE gpa_calculator;

-- 1. Students Identity Profiles Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    reg_no VARCHAR(50) NOT NULL UNIQUE,
    gender VARCHAR(10) NOT NULL,
    programme VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    photo_path VARCHAR(255) DEFAULT 'uploads/default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Modules Relational Results Table
CREATE TABLE IF NOT EXISTS modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    module_name VARCHAR(100) NOT NULL,
    module_code VARCHAR(20) NOT NULL,
    marks INT NOT NULL,
    credits INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
🧮 Academic Calculation Logic & FormulasThe client-side JavaScript engine converts numerical marks into grade points using standard institutional tiers:Marks RangeLetter GradeGrade Point (GP)70 – 100A560 – 69B+450 – 59B340 – 49C235 – 39D10 – 34F0Mathematical ModelFor a set of academic modules where each module $i$ has an assigned credit hour value ($C_i$) and a calculated Grade Point ($GP_i$) based on raw marks obtained:$$\text{GPA} = \frac{\sum_{i=1}^{n} (GP_i \times C_i)}{\sum_{i=1}^{n} C_i}$$The interface continuously executes this mathematical computation on every keyboard or click event inside the data entries table via jQuery.🚀 Step-by-Step Installation & Deployment GuideFollow these steps to deploy and execute the application in a local server environment:Prerequisite EnvironmentDownload and install an integrated web development environment like XAMPP (Apache server, PHP interpreter, MySQL database engine bundle).1. Place the Source FilesLocate your server's web root directory:Windows Platforms: C:\\xampp\\htdocs\\macOS Platforms: /Applications/XAMPP/htdocs/Create an empty directory named gpa_app inside htdocs and paste all project files (register.php, login.php, dashboard.php, db.php, style.css, logout.php, and database.sql) into it.2. Instantiate Storage SubdirectoryEnsure there is a folder named uploads inside your gpa_app folder. This directory must have active write permissions enabled so PHP can store uploaded profile images. Place a default placeholder image named default.png inside it.3. Configure the DatabaseLaunch the XAMPP Control Panel and activate both the Apache and MySQL core services.Open your browser and navigate to the graphical management client: http://localhost/phpmyadmin/Click New in the left panel, input gpa_calculator as the Database Name, and click Create.Select the newly created gpa_calculator database from the listing, open the SQL execution tab, paste the full code contents from your database.sql file, and execute by clicking Go.4. Verify Server CredentialsOpen db.php in a text editor and verify that the authentication parameters match your local server infrastructure database access rules:PHP$host = "localhost";
$user = "root";     // Default XAMPP username
$pass = "";         // Default XAMPP password is empty
$dbname = "gpa_calculator";
5. Initialize the Portal LoopLaunch your web browser and target the initial landing point to begin verification:Plaintexthttp://localhost/gpa_app/register.php
💡 Academic Presentation Master StrategyWhen showcasing this application to your peers or evaluation board, emphasize these engineering highlights to maximize your evaluation marks:Defensive Programming (Data Validation): Highlight how the system uses input bounds (min="0" max="100") and parameter escapes to block malicious inputs or calculation breaks.Asynchronous UX Design: Show off the instant profile photo preview widget. Explain that using the FileReader API allows images to render immediately client-side, making the interface feel faster.Optimized Client vs. Server Balance: Explain that GPA calculation occurs on the client side via jQuery to eliminate slow, repetitive server rounds. Back-end PHP processing is intentionally reserved for deep tasks like security token verification and atomic database commits.Data Isolation: Call out how the database design wraps multiple child rows (modules) securely around a single parent entity (students) via explicit relational foreign constraints."""with open("README.md", "w", encoding="utf-8") as f:f.write(readme_content)print("File generated successfully.")Your Markdown README file is ready
[file-tag: code-generated-file-0-1779694770663988517]

Here is a look at the comprehensive, professional `README.md` file I have generated for your project workspace. This document is written to match standard software engineering practices, featuring clear system diagrams, directory layouts, mathematical models, and deployment steps that will impress your teacher and peers.

***

# 🎓 Student Management & Dynamic GPA Calculator Portal

A professional, full-stack responsive web application designed to streamline student profile management, authentication, and real-time academic performance tracking. Built using a robust architecture of **HTML5, CSS3, JavaScript (jQuery), PHP, and MySQL**, this system moves beyond static calculation tools to deliver a fully persistent, secure enterprise-level student portal.

---

## 🛠️ System Architecture & Technology Stack

The application relies on a modular, decoupled architecture following a standard **Client-Server-Database** design pattern:

```text
                  +---------------------------------------+
                  |         Presentation Layer            |
                  |  (HTML5, CSS3, Bootstrap 5 Theme)    |
                  +-------------------+-------------------+
                                      |
                           Interactive UI Controls
                                      |
                                      v
                  +---------------------------------------+
                  |          Client-Side Engine           |
                  |          (JavaScript & jQuery)        |
                  +-------------------+-------------------+
                                      |
                         Asynchronous Data Submissions
                                      |
                                      v
                  +---------------------------------------+
                  |           Server-Side Engine          |
                  |         (PHP Core Handling & Session) |
                  +-------------------+-------------------+
                                      |
                           Prepared MySQL Queries
                                      |
                                      v
                  +---------------------------------------+
                  |        Persistent Data Store          |
                  |         (MySQL Relational Tables)     |
                  +---------------------------------------+
1. Presentation Layer (HTML5, CSS3, Bootstrap 5)Responsive Layout Grid: Renders seamlessly across cellular viewports, tablets, and desktop workstations using Bootstrap 5's fluid structural components.Professional Typography & Aesthetics: Implements a modern Deep Slate & Charcoal UI Theme with crisp visual borders, high contrast elements, and customized typography.2. Client-Side Processing Engine (JavaScript & jQuery)Live Media Input Stream: Utilizes the JavaScript FileReader API to instantly ingest file streams, providing immediate on-screen rendering of student photo identification files before they are pushed to the server.Instantaneous Math Engine: Intercepts input modifications across marks and credits fields using jQuery events, calculating weighted cumulative metrics in real-time.3. Server-Side Execution Bridge (PHP)Secure Authentication Engine: Guards private dashboards via native PHP native token tracking (session_start()).Input Isolation & Escaping: Standardizes validation protocols by wrapping data inputs through SQL injection defense functions (mysqli_real_escape_string).Cryptographic Hashing: Secures raw credentials by routing passwords through industrial-grade BCRYPT hashing pipelines (password_hash).4. Relational Storage Layer (MySQL)Referential Data Integrity: Employs a primary/foreign key structure linking independent academic modules directly back to individual verified student records.Automated Data Maintenance: Implements an ON DELETE CASCADE constraint on relational links, executing clean table maintenance and removing orphan records automatically.📂 Project Directory StructurePlaintextgpa_app/
│
├── uploads/               # Storage directory for student identification profile images
│   └── default.png        # Default system avatar canvas placeholder
│
├── database.sql           # Complete relational MySQL schema definition script
├── db.php                 # Core MySQLi database environment connection configuration
├── style.css              # Custom Deep Slate professional theme stylesheet definitions
├── register.php           # Onboarding form controller with live file image upload previews
├── login.php              # Security gateway and session token provision handler
├── dashboard.php          # Main execution grid, CRUD visual table, and GPA math engine
└── logout.php             # Explicit session terminal controller and resource cleanup
💾 Database Schema BlueprintThe system maps data configurations across two linked tables to guarantee atomic persistence:SQLCREATE DATABASE IF NOT EXISTS gpa_calculator;
USE gpa_calculator;

-- 1. Students Identity Profiles Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    reg_no VARCHAR(50) NOT NULL UNIQUE,
    gender VARCHAR(10) NOT NULL,
    programme VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    photo_path VARCHAR(255) DEFAULT 'uploads/default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Modules Relational Results Table
CREATE TABLE IF NOT EXISTS modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    module_name VARCHAR(100) NOT NULL,
    module_code VARCHAR(20) NOT NULL,
    marks INT NOT NULL,
    credits INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
🧮 Academic Calculation Logic & FormulasThe client-side JavaScript engine converts numerical marks into grade points using standard institutional tiers:Marks RangeLetter GradeGrade Point (GP)70 – 100A560 – 69B+450 – 59B340 – 49C235 – 39D10 – 34F0Mathematical ModelFor a set of academic modules where each module $i$ has an assigned credit hour value ($C_i$) and a calculated Grade Point ($GP_i$) based on raw marks obtained:$$\text{GPA} = \frac{\sum_{i=1}^{n} (GP_i \times C_i)}{\sum_{i=1}^{n} C_i}$$The interface continuously executes this mathematical computation on every keyboard or click event inside the data entries table via jQuery.🚀 Step-by-Step Installation & Deployment GuideFollow these steps to deploy and execute the application in a local server environment:Prerequisite EnvironmentDownload and install an integrated web development environment like XAMPP (Apache server, PHP interpreter, MySQL database engine bundle).1. Place the Source FilesLocate your server's web root directory:Windows Platforms: C:\xampp\htdocs\macOS Platforms: /Applications/XAMPP/htdocs/Create an empty directory named gpa_app inside htdocs and paste all project files (register.php, login.php, dashboard.php, db.php, style.css, logout.php, and database.sql) into it.2. Instantiate Storage SubdirectoryEnsure there is a folder named uploads inside your gpa_app folder. This directory must have active write permissions enabled so PHP can store uploaded profile images. Place a default placeholder image named default.png inside it.3. Configure the DatabaseLaunch the XAMPP Control Panel and activate both the Apache and MySQL core services.Open your browser and navigate to the graphical management client: http://localhost/phpmyadmin/Click New in the left panel, input gpa_calculator as the Database Name, and click Create.Select the newly created gpa_calculator database from the listing, open the SQL execution tab, paste the full code contents from your database.sql file, and execute by clicking Go.4. Verify Server CredentialsOpen db.php in a text editor and verify that the authentication parameters match your local server infrastructure database access rules:PHP$host = "localhost";
$user = "root";     // Default XAMPP username
$pass = "";         // Default XAMPP password is empty
$dbname = "gpa_calculator";
5. Initialize the Portal LoopLaunch your web browser and target the initial landing point to begin verification:Plaintexthttp://localhost/gpa_app/register.php
💡 Academic Presentation Master StrategyWhen showcasing this application to your peers or evaluation board, emphasize these engineering highlights to maximize your evaluation marks:Defensive Programming (Data Validation): Highlight how the system uses input bounds (min="0" max="100") and parameter escapes to block malicious inputs or calculation breaks.Asynchronous UX Design: Show off the instant profile photo preview widget. Explain that using the FileReader API allows images to render immediately client-side, making the interface feel faster.Optimized Client vs. Server Balance: Explain that GPA calculation occurs on the client side via jQuery to eliminate slow, repetitive server rounds. Back-end PHP processing is intentionally reserved for deep tasks like security token verification and atomic database commits.Data Isolation: Call out how the database design wraps multiple child rows (modules) securely around a single parent entity (students) via explicit relational foreign constraints.