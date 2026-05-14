# 📁 File Sharing System

A simple **File Sharing System** built with **PHP + MySQL** that allows users to upload files, generate shareable links, download shared files, and delete uploaded files.

---

## 🚀 Features

* 📤 Upload files
* 🔗 Generate unique share links
* 📥 Download shared files
* 🗑 Delete uploaded files
* 🎨 Clean Bootstrap UI
* ⚡ Fast and lightweight

---

## 📂 Folder Structure

```bash
file-sharing/
│── index.php
│── upload.php
│── share.php
│── delete.php
│── db.php
│── uploads/
```

---

## ⚙️ Installation

### 1️⃣ Clone or Download Project

```bash
git clone https://github.com/yogeshkumarsaini/File-Sharing-System.git
```

### 2️⃣ Move Project Folder

Copy project folder into:

```bash
xampp/htdocs/
```

### 3️⃣ Create Database

Open **phpMyAdmin** and run:

```sql
CREATE DATABASE file_share_system;

USE file_share_system;

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_name VARCHAR(255),
    stored_name VARCHAR(255),
    share_code VARCHAR(100),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4️⃣ Run Project

```bash
http://localhost/file-sharing/
```
