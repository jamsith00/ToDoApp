# 📝 To-Do Task Web Application

A simple To-Do web application built using **HTML, CSS, JavaScript, PHP, and MySQL**.
Users can add, view, and mark tasks as completed. The app displays only the **most recent 5 tasks** dynamically using AJAX.

---

## 🚀 Features

- Add new tasks with title and description
- Display the 5 most recent tasks automatically
- Mark tasks as completed (updates instantly)
- Responsive and clean layout
- Backend powered by PHP + MySQL (using PDO)

---

## 📁 Folder Structure

project-root/
│
├── index.html # Frontend main UI
├── style.css # Frontend styles
├── app.js # Handles task fetching, adding, marking done
│
└── backend/
├── config.php # Database connection (PDO)
└── api/
└── tasks.php # API for CRUD operations (GET, POST, PATCH)