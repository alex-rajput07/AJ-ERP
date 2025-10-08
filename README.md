# AJ ERP System

The **AJ ERP System** is a sophisticated digital platform designed to meet the specific needs of educational institutions. It integrates four distinct panels—**Student**, **Teacher**, **Admin**, and **Parent**—each offering unique functionalities to streamline operations, enhance communication, and foster collaboration among stakeholders in the school community.

## Features

### Student Panel

The **Student Panel** provides students with access to essential academic and personal information. Key features include:

- **Personal Dashboard**: View personal details, academic records, timetable, and upcoming assignments.
- **Attendance Tracking**: Check attendance records and receive notifications for absences.
- **Gradebook**: Access grades for assessments, exams, and overall academic performance.
- **Assignments and Homework**: Submit assignments online, view deadlines, and receive feedback from teachers.
- **Announcements**: Stay updated with school announcements, events, and important notices.

### Teacher Panel

The **Teacher Panel** empowers educators with tools for efficient classroom management and student assessment. Key features include:

- **Class Management**: Create and manage class schedules, attendance, and seating arrangements.
- **Grade Management**: Enter and update grades, generate progress reports, and analyze student performance.
- **Assignment Management**: Assign and distribute homework, projects, and assessments electronically.
- **Communication**: Communicate with students and parents through messaging and announcements.
- **Resource Sharing**: Share educational resources, lesson plans, and supplementary materials.

### Admin Panel

The **Admin Panel** serves as the backbone of the system, providing comprehensive oversight and administrative control. Key features include:

- **User Management**: Manage user accounts, roles, permissions, and access levels.
- **Data Management**: Maintain student records, academic calendars, and institutional data.
- **Finance Management**: Monitor fee payments, generate invoices, and track financial transactions.
- **Report Generation**: Generate and analyze various reports on attendance, academic performance, and administrative metrics.
- **System Configuration**: Configure system settings, customize workflows, and manage integrations.

### Parent Panel

The **Parent Panel** enables parents and guardians to actively participate in their child’s education and stay informed about their progress. Key features include:

- **Student Progress**: View academic grades, attendance records, and performance reports.
- **Communication**: Communicate with teachers and school administration through messaging and notifications.
- **Attendance Notifications**: Receive real-time updates on student attendance and absences.
- **Fee Management**: View fee schedules, make online payments, and track payment history.
- **Calendar and Events**: Access school calendars, upcoming events, and important dates.

## How it Works

The **AJ ERP System** facilitates seamless collaboration and communication among students, teachers, administrators, and parents, enhancing efficiency, transparency, and overall educational outcomes within the institution.

## Installation

To set up the **AJ ERP System** using **XAMPP**, follow the steps below:

### 1. Install XAMPP & Clone Project

**XAMPP** is a free and open-source cross-platform web server solution stack package. It includes Apache, MySQL, PHP, and Perl.

#### Step-by-Step Installation of XAMPP:

1. **Download XAMPP**:
   - Go to the [XAMPP official website](https://www.apachefriends.org/download.html).
   - Select the version suitable for your operating system (Windows, macOS, or Linux).

2. **Install XAMPP**:
   - Run the downloaded installer.
   - Follow the on-screen instructions to install XAMPP.
   - Once installed, open the **XAMPP Control Panel**.

3. **Start Apache and MySQL**:
   - Open the **XAMPP Control Panel**.
   - Start the **Apache** and **MySQL** services by clicking the `Start` button next to each.

4. **Clone the Repository into `htdocs`**:
   - Navigate to your `htdocs` directory (usually `C:\xampp\htdocs`).
   - Clone the repository into a folder named `AJ`.
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/yourusername/school-management-system.git AJ
   ```

### 2. Set up the Database

If your project uses MySQL, you need to configure the database.

1. **Open phpMyAdmin**
  1. Open your web browser and go to:  
     `http://localhost/phpmyadmin`
  
  2. Log in with the default credentials:  
   - **Username:** `root`  
   - **Password:** (leave blank by default)

2. **Create a New Database**
  1. In phpMyAdmin, click on the **Databases** tab.
  2. Enter a name for the database (e.g., `aj_erp`) and click **Create**.

3. **Import the SQL File**
  1. Navigate to the project directory `C:\xampp\htdocs\AJ\` and find the `.sql` file.
   - Select the newly created database.
   - Click on the **Import** tab.
   - Upload the provided SQL file.

## Access the Project

- **Student Panel:**
  `http://localhost/AJ/student`

- **Teacher Panel:**
  `http://localhost/AJ/teacher`

- **Admin Panel:**
  `http://localhost/AJ/admin`

- **Parent Panel:**
  `http://localhost/AJ/parent`

## Test Credentials
**Login URL:** `http://localhost/AJ/login.php`
- #### Admin Panel
  
  - **Username:** `11@example.com`
  - **Password:** `1111`
