# 📸 Visitor Photo Slideshow Management System

A web-based photo management and slideshow application built using **Core PHP, MySQL (InnoDB), HTML5 and CSS3**. The system allows visitors to submit their names and photos, which are displayed automatically in a slideshow on a shared screen such as a smart TV or computer.

The application also supports returning visitors, allowing their previously uploaded photos to appear alongside their latest submissions.

## ✨ Features

### 👤 Visitor Module
- Visitors can submit their name and upload multiple photos.
- Public-display consent is requested before displaying photos.
- Returning visitors can be identified and their previous photos retrieved.
- Newly uploaded photos are added to the visitor's photo collection.

### 🖼️ Automatic Slideshow
- Automatically displays approved visitor photos.
- Each photo is displayed for a specified duration.
- Newly uploaded photos can be included in the slideshow.
- Designed for continuous display on a smart TV or computer.

### 🔐 Admin Module
- Secure admin login.
- Manage uploaded visitor photos.
- Review and moderate photos before public display.
- Manage visitor submissions.

### 🛡️ Validation & Security
- Validate uploaded file types.
- Restrict file upload sizes.
- Validate visitor input.
- Protect against unauthorized admin access.
- Store visitor and photo information in a relational database.
- Handle multiple visitor submissions through independent upload records.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP (Core PHP) | Backend development |
| MySQL | Database management |
| InnoDB | Relational database storage engine |
| HTML5 | Page structure |
| CSS3 | Styling and animations |
| JavaScript | Client-side interactions |
| XAMPP | Local development environment |
| Apache | Local web server |

## 📂 Project Structure

```text
visitor-photo-slideshow/
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   └── ...
│
├── app/
│   └── includes/
│       └── functions.php
│
├── public/
│   ├── index.php
│   ├── upload.php
│   ├── slideshow.php
│   └── ...
│
├── uploads/
│   └── ...
│
├── database/
│   └── database.sql
│
├── scripts/
│   └── create_admin.php
│
├── .env.example
├── .gitignore
├── ASSUMPTIONS.md
├── ARCHITECTURE.md
├── AI_LOG.md
└── README.md
```

*Note: The structure above is illustrative. Adjust it to match the actual files and folders in your repository.*

## ⚙️ Installation & Setup

Follow these steps to run the project locally.

### 1. Install Requirements

Install:
- XAMPP
- PHP (included with XAMPP)
- MySQL (included with XAMPP)
- A web browser

### 2. Clone the Repository

Open your terminal and execute:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Alternatively, download the repository as a ZIP file and extract it.

### 3. Move the Project

Place the project folder inside:

```text
C:\xampp\htdocs\
```

### 4. Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 5. Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `visitor_photo_slideshow`.
3. Select the database.
4. Import the project's SQL file from the `database/` folder.
5. Ensure the database tables use the **InnoDB** storage engine.

### 6. Configure Database Connection

Update the database configuration in the project's configuration file.

Example:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "visitor_photo_slideshow";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
```

Use the actual credentials and configuration structure of your project.

### 7. Run the Application

Open your browser and visit:

```text
http://localhost/visitor-photo-slideshow/
```

The application should now be accessible locally.

## 🗄️ Database Information

The project uses **MySQL with the InnoDB storage engine**.

InnoDB is used because it supports:

- Transactions.
- Foreign key constraints.
- Referential integrity.
- Reliable database operations.
- Concurrent database access.

The database stores visitor information, uploaded photo records and administrative information.

## 🧪 Testing

The following scenarios should be tested:

| Test Case | Expected Result |
|---|---|
| Submit visitor name | Visitor information is saved |
| Upload valid photos | Photos are uploaded successfully |
| Upload invalid file type | Upload is rejected |
| Upload oversized file | Upload is rejected |
| Returning visitor | Previous photos are retrieved |
| Public-display consent denied | Photos are not displayed publicly |
| Admin login | Authorized admin can access dashboard |
| Photo moderation | Admin can approve or reject submissions |
| Multiple uploads | Each submission is handled correctly |
| Slideshow display | Approved photos appear automatically |

## 🔒 Privacy & Consent

Since the application displays visitor photographs publicly, privacy is an important consideration.

- Visitors should be informed about public photo display.
- Explicit consent should be obtained before public display.
- Photos without consent should not be displayed.
- Administrative access should be protected.

## 🚀 Future Improvements

- Cloud-based image storage.
- Real-time slideshow updates.
- Improved admin analytics.
- QR-code-based visitor identification.
- Advanced image moderation.
- Responsive mobile interface.

## 📌 Assignment Information

**Subject:** Large Language Models (LLM)  
**Project:** Visitor Photo Slideshow Management System  
**Backend:** Core PHP  
**Database:** MySQL (InnoDB)  
**Frontend:** HTML5, CSS3 and JavaScript

This project was developed as part of an academic assignment to demonstrate application development, database design, AI-assisted development and practical problem-solving.

## 👩‍💻 Author

**Priyanki**

GitHub: # 📸 Visitor Photo Slideshow Management System

A web-based photo management and slideshow application built using **Core PHP, MySQL (InnoDB), HTML5 and CSS3**. The system allows visitors to submit their names and photos, which are displayed automatically in a slideshow on a shared screen such as a smart TV or computer.

The application also supports returning visitors, allowing their previously uploaded photos to appear alongside their latest submissions.

## ✨ Features

### 👤 Visitor Module
- Visitors can submit their name and upload multiple photos.
- Public-display consent is requested before displaying photos.
- Returning visitors can be identified and their previous photos retrieved.
- Newly uploaded photos are added to the visitor's photo collection.

### 🖼️ Automatic Slideshow
- Automatically displays approved visitor photos.
- Each photo is displayed for a specified duration.
- Newly uploaded photos can be included in the slideshow.
- Designed for continuous display on a smart TV or computer.

### 🔐 Admin Module
- Secure admin login.
- Manage uploaded visitor photos.
- Review and moderate photos before public display.
- Manage visitor submissions.

### 🛡️ Validation & Security
- Validate uploaded file types.
- Restrict file upload sizes.
- Validate visitor input.
- Protect against unauthorized admin access.
- Store visitor and photo information in a relational database.
- Handle multiple visitor submissions through independent upload records.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP (Core PHP) | Backend development |
| MySQL | Database management |
| InnoDB | Relational database storage engine |
| HTML5 | Page structure |
| CSS3 | Styling and animations |
| JavaScript | Client-side interactions |
| XAMPP | Local development environment |
| Apache | Local web server |

## 📂 Project Structure

```text
visitor-photo-slideshow/
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   └── ...
│
├── app/
│   └── includes/
│       └── functions.php
│
├── public/
│   ├── index.php
│   ├── upload.php
│   ├── slideshow.php
│   └── ...
│
├── uploads/
│   └── ...
│
├── database/
│   └── database.sql
│
├── scripts/
│   └── create_admin.php
│
├── .env.example
├── .gitignore
├── ASSUMPTIONS.md
├── ARCHITECTURE.md
├── AI_LOG.md
└── README.md
```

*Note: The structure above is illustrative. Adjust it to match the actual files and folders in your repository.*

## ⚙️ Installation & Setup

Follow these steps to run the project locally.

### 1. Install Requirements

Install:
- XAMPP
- PHP (included with XAMPP)
- MySQL (included with XAMPP)
- A web browser

### 2. Clone the Repository

Open your terminal and execute:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Alternatively, download the repository as a ZIP file and extract it.

### 3. Move the Project

Place the project folder inside:

```text
C:\xampp\htdocs\
```

### 4. Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 5. Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `visitor_photo_slideshow`.
3. Select the database.
4. Import the project's SQL file from the `database/` folder.
5. Ensure the database tables use the **InnoDB** storage engine.

### 6. Configure Database Connection

Update the database configuration in the project's configuration file.

Example:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "visitor_photo_slideshow";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
```

Use the actual credentials and configuration structure of your project.

### 7. Run the Application

Open your browser and visit:

```text
http://localhost/visitor-photo-slideshow/
```

The application should now be accessible locally.

## 🗄️ Database Information

The project uses **MySQL with the InnoDB storage engine**.

InnoDB is used because it supports:

- Transactions.
- Foreign key constraints.
- Referential integrity.
- Reliable database operations.
- Concurrent database access.

The database stores visitor information, uploaded photo records and administrative information.

## 🧪 Testing

The following scenarios should be tested:

| Test Case | Expected Result |
|---|---|
| Submit visitor name | Visitor information is saved |
| Upload valid photos | Photos are uploaded successfully |
| Upload invalid file type | Upload is rejected |
| Upload oversized file | Upload is rejected |
| Returning visitor | Previous photos are retrieved |
| Public-display consent denied | Photos are not displayed publicly |
| Admin login | Authorized admin can access dashboard |
| Photo moderation | Admin can approve or reject submissions |
| Multiple uploads | Each submission is handled correctly |
| Slideshow display | Approved photos appear automatically |

## 🔒 Privacy & Consent

Since the application displays visitor photographs publicly, privacy is an important consideration.

- Visitors should be informed about public photo display.
- Explicit consent should be obtained before public display.
- Photos without consent should not be displayed.
- Administrative access should be protected.

## 🚀 Future Improvements

- Cloud-based image storage.
- Real-time slideshow updates.
- Improved admin analytics.
- QR-code-based visitor identification.
- Advanced image moderation.
- Responsive mobile interface.

## 👩‍💻 Author

**Priyanki**

GitHub: https://github.com/priyankie

---
