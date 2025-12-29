# 🏆 Gymkhana Management System
### Government Polytechnic Kolhapur

A comprehensive web-based application for managing college sports and extracurricular activities. This system streamlines student registrations, faculty coordination, tournament scheduling, and achievement tracking for the Gymkhana department.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

---

## 📋 Table of Contents

- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Database Setup](#-database-setup)
- [Project Structure](#-project-structure)
- [User Roles](#-user-roles)
- [Screenshots](#-screenshots)
- [Contributing](#-contributing)
- [License](#-license)

---

## ✨ Features

### 👨‍🎓 Student Module
- ✅ Student registration with personal details
- ✅ Secure login system
- ✅ Register for up to 5 games/sports
- ✅ View registration status
- ✅ Password management (change/forgot password)
- ✅ Personalized dashboard

### 👨‍🏫 Faculty Module
- ✅ Faculty registration with department & game assignment
- ✅ View registered students for assigned games
- ✅ Select and finalize students for tournaments
- ✅ Priority-based student selection (Male/Female categories)
- ✅ Record tournament achievements and results
- ✅ Dedicated faculty dashboard

### 👨‍💼 Admin Module
- ✅ Admin dashboard for overall management
- ✅ Schedule new tournaments (date, venue, time)
- ✅ View all registered students and faculty
- ✅ Database backup functionality
- ✅ Tournament requirements management

### 📧 Additional Features
- ✅ Email notifications using PHPMailer
- ✅ Responsive design for all devices
- ✅ Animated UI with smooth transitions
- ✅ Image gallery for events
- ✅ Contact form

---

## 🛠 Tech Stack

| Component | Technology |
|-----------|------------|
| **Backend** | PHP 7.x+ |
| **Database** | MySQL |
| **Frontend** | HTML5, CSS3, JavaScript |
| **CSS Framework** | Bootstrap 4.1.1 |
| **Icons** | Font Awesome 5 |
| **Fonts** | Google Fonts (Poppins) |
| **Animations** | Animate.css, WOW.js |
| **Email** | PHPMailer (SMTP) |
| **Server** | Apache (XAMPP) |

---

## 🚀 Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any PHP + MySQL environment)
- Web browser (Chrome, Firefox, Edge)
- Git (optional)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/gymkhana-management-system.git
   ```

2. **Move to XAMPP htdocs**
   ```bash
   # Windows
   move gymkhana-management-system C:\xampp\htdocs\

   # Or copy manually to: C:\xampp\htdocs\
   ```

3. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

4. **Create Database**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database named `project`
   - Import the SQL file (if available) or create tables manually

5. **Configure Database Connection**
   - Open `connect.php`
   - Update credentials if needed:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $database = "project";
   ```

6. **Access the Application**
   ```
   http://localhost/gymkhana-management-system/
   ```



## 📁 Project Structure

```
gymkhana-management-system/
│
├── 📄 README.md               # Project documentation
│
├── 📂 public/                 # Public facing pages
│   ├── index.html             # Landing page
│   ├── loginHome.html         # Login selection page
│   ├── contact.html           # Contact form
│   └── mailProgram.html       # Mail program page
│
├── 📂 student/                # Student module
│   ├── userSignup.php         # Student registration
│   ├── userLogin.php          # Student login
│   ├── studentDashboard.php   # Student dashboard
│   ├── gameRegistration.php   # Game registration form
│   ├── gameRegistration_display.php
│   ├── studentchange_password.php
│   ├── forgotPass.php
│   ├── studentInfo.php
│   ├── selectGame.php
│   └── student_logout.php
│
├── 📂 faculty/                # Faculty module
│   ├── facultySignup.php      # Faculty registration
│   ├── facultyLogin.php       # Faculty login
│   ├── facultyDashboard.php   # Faculty dashboard
│   ├── facultyHome.html       # Faculty home page
│   ├── finalStudents.php      # Select students for tournament
│   ├── facultySelectedStu.php # Handle student selection
│   ├── faculty_selectedFinalStu.php
│   ├── finalFaculty.php
│   ├── finalstudentinfo.php
│   ├── finalStu_game.php
│   ├── achievement.php        # Record achievements
│   ├── facultyinfo.php
│   ├── facultychange_password.php
│   ├── facultyforgot_pass.php
│   └── facultylogout.php
│
├── 📂 admin/                  # Admin module
│   ├── admin_dashboard.html   # Admin dashboard
│   ├── admin_login.php        # Admin login
│   ├── admin_schedule.php     # Schedule tournaments
│   ├── admininfo.php
│   ├── adminforgot_pass.php
│   ├── adminlogout.php
│   ├── backup.php             # Database backup
│   ├── registeredStudents.php # View all students
│   ├── displayFacultyInfo.php # View all faculty
│   ├── requirement.php        # Tournament requirements
│   ├── tournamentinfo.php
│   ├── tournamentreqInfo.php
│   └── tournamentresultInfo.php
│
├── 📂 display/                # Display/View pages
│   ├── display.php
│   ├── achievement_display.php
│   ├── display_final_students.php
│   ├── image_display.php
│   ├── requirement_display.php
│   └── scheduling_display.php
│
├── 📂 includes/               # Shared PHP files
│   ├── connect.php            # Database connection
│   ├── mail.php               # PHPMailer configuration
│   └── indexMail.php          # Mail handling
│
├── 📂 assets/                 # Static assets
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   └── animate.css        # Animation styles
│   ├── js/
│   │   ├── script.js          # Main JavaScript
│   │   ├── dashboardScript.min.js
│   │   ├── scrollIt.min.js
│   │   └── wow.min.js
│   └── images/                # Image assets
│
├── 📂 phpmailer/              # PHPMailer library
│   ├── src/
│   └── language/
│
└── 📂 upload/                 # User uploads
```

---

## 👥 User Roles

### 🎓 Student
| Feature | Description |
|---------|-------------|
| Registration | Sign up with roll number, email, branch, year |
| Game Selection | Choose up to 5 games to participate |
| Dashboard | View profile and registration status |
| Password Reset | Change or recover password |

### 🏫 Faculty
| Feature | Description |
|---------|-------------|
| Registration | Sign up with department and assigned game |
| Student View | See all students registered for their game |
| Selection | Select and prioritize students for tournaments |
| Achievements | Record tournament results |

### ⚙️ Admin
| Feature | Description |
|---------|-------------|
| Tournament | Schedule new tournaments |
| Overview | View all students and faculty |
| Backup | Export database to CSV |
| Management | Manage requirements and schedules |

---



## 🔧 Configuration

### Email Setup (PHPMailer)
Edit `mail.php` to configure SMTP settings:

```php
$mail->Host       = 'smtp.gmail.com';
$mail->Username   = 'your-email@gmail.com';
$mail->Password   = 'your-app-password';
$mail->Port       = 465;
```

> **Note:** Use [Google App Passwords](https://support.google.com/accounts/answer/185833) for Gmail SMTP.

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a new branch (`git checkout -b feature/YourFeature`)
3. Commit your changes (`git commit -m 'Add YourFeature'`)
4. Push to the branch (`git push origin feature/YourFeature`)
5. Open a Pull Request

---

## 📝 Future Enhancements

- [ ] Password hashing for security
- [ ] CSRF protection on forms
- [ ] RESTful API integration
- [ ] Mobile app development
- [ ] Real-time notifications
- [ ] Report generation (PDF export)
- [ ] Multi-language support

---

## 👨‍💻 Authors

- **Sakshi Patil** - *Initial work* - [GitHub Profile](https://github.com/sakshipatil)

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- Government Polytechnic Kolhapur
- Gymkhana Department
- All contributors and testers

---

<p align="center">
  Made with ❤️ for Government Polytechnic Kolhapur
</p>

<p align="center">
  <a href="#-gymkhana-management-system">Back to Top ⬆️</a>
</p>
