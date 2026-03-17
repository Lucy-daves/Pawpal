# Pawpal
Connect with adorable pets waiting for their forever family. Adopt, love, and cherish.
# 🐾 PawPal – Pet Adoption & Service Platform

> A full-stack PHP web application where users can browse adoptable pets, view detailed pet bios, book pet services, and submit adoption applications.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat&logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Custom-FF7A7A?style=flat&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-FFD6A5?style=flat&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/Server-XAMPP-FB7A24?style=flat&logo=apache&logoColor=white)

---

## 📸 Pages Overview

| Page | Description |
|------|-------------|
| `index.php` | Homepage with hero, featured pet cards, services preview, success stories & CTA |
| `pets.php` | Full pet listing with filter tabs (Dogs, Cats, Rabbits, Birds, Fish) and circular profile cards |
| `pet_bio.php` | Individual pet biography page with story, quick info, energy level, needs & adopt CTA |
| `adoption.php` | Full adoption application form |
| `services.php` | Services listing (Grooming, Vet, Walking, Boarding) with booking form |
| `login.php` | Login page with server-side validation |
| `register.php` | Registration page with server-side validation |

---

## ✨ Features

- 🐶 **Pet Listings** — 10 pets with real photos, circular spinning avatar cards, filter by type
- 📋 **Pet Biographies** — Story, energy level, quick info tiles, favourite toy, food, daily habits
- ❤️ **Adoption Form** — Full multi-step application form with validation
- 🛁 **Services** — Grooming, Vet Checkup, Pet Walking, Pet Boarding with booking form
- 🔐 **Auth System** — Login & Register with PHP sessions (demo account included)
- 🐾 **Custom Cursor** — Animated paw cursor + click trail effect
- 🌿 **Floating Paws** — Animated background paw prints
- 📱 **Fully Responsive** — Mobile-friendly layout on all screen sizes
- ✅ **Scroll Reveal** — Elements animate into view on scroll
- 🔔 **Toast Notifications** — Success/error feedback toasts
- 🗄️ **MySQL Ready** — DB schema included, PDO prepared statements stubbed in

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.x, MySQL via PDO
- **Frontend:** HTML5, CSS3 (custom, no framework), Vanilla JavaScript
- **Fonts:** Google Fonts — Baloo 2 & Nunito
- **Icons:** Font Awesome 6.5
- **Server:** Apache via XAMPP

---

## 🚀 Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (Apache + MySQL)
- A web browser

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/pawpal-php.git
```

**2. Move to XAMPP's htdocs folder**
```
C:\xampp\htdocs\pawpal-php\       ← Windows
/Applications/XAMPP/htdocs/pawpal-php/  ← macOS
```

**3. Start XAMPP**
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

**4. Set up the database**
- Open your browser and go to `http://localhost/phpmyadmin`
- Click **SQL** tab
- Copy and paste the contents of `pawpal_db.sql`
- Click **Go**

**5. Open the app**
```
http://localhost/pawpal-php/
```

---

## 🔑 Demo Login

| Field | Value |
|-------|-------|
| Email | `demo@pawpal.com` |
| Password | `demo1234` |

---

## 📁 Project Structure

```
pawpal-php/
├── index.php           ← Homepage
├── pets.php            ← Pet listing page
├── pet_bio.php         ← Individual pet biography
├── adoption.php        ← Adoption application form
├── services.php        ← Services & booking
├── login.php           ← User login
├── register.php        ← User registration
├── pawpal_db.sql       ← MySQL database schema
│
├── php/
│   ├── header.php      ← Shared navbar (included in all pages)
│   ├── footer.php      ← Shared footer + modal
│   ├── db.php          ← PDO MySQL connection
│   └── logout.php      ← Session destroy + redirect
│
├── css/
│   └── style.css       ← All styles
│
└── js/
    └── script.js       ← Cursor, animations, navbar, modals, toasts
```

---

## 🗄️ Database Schema

Three tables are created by `pawpal_db.sql`:

- **`users`** — Registered user accounts (fname, lname, email, hashed password, pet preference)
- **`adoptions`** — Adoption applications (applicant details, home info, pet choice, reason)
- **`bookings`** — Service bookings (owner info, pet details, service type, date/time, status)

> The forms include TODO comments with ready-to-uncomment PDO prepared statements for saving data.

---

## 🎨 Color Palette

| Name | Hex | Usage |
|------|-----|-------|
| Soft Coral | `#FF7A7A` | Primary, buttons, highlights |
| Warm Peach | `#FFD6A5` | Backgrounds, badges |
| Paw Brown | `#8D6E63` | Text accents, labels |
| Cream | `#FFF8F0` | Page background |
| Mint Green | `#9FE3C3` | Energy dots, accents |
| Charcoal | `#2F2F2F` | Body text, footer |

---

## 📌 Roadmap / TODOs

- [ ] Connect adoption form to database
- [ ] Connect booking form to database
- [ ] Connect register/login to database
- [ ] Admin dashboard to manage pets and applications
- [ ] Email notifications on adoption submission
- [ ] Pet search by name
- [ ] Upload pet images via admin panel

---

## 👤 Author

Built with ❤️ as a full-stack PHP project.  
Feel free to fork, improve, and make it your own! 🐾

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
