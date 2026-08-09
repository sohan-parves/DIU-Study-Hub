# DIU Study Hub — Student Learning Platform

Frontend এবং Backend একই project folder-এর ভিতরে থাকবে, কিন্তু কাজ আলাদা করে ভাগ করা হয়েছে যাতে দুইজন সহজে parallel এ কাজ করতে পারে।

---

## Team Work

### 👨‍🎨 Sohan (Frontend)

তুমি কাজ করবে:

- Figma → HTML/CSS
- Responsive Design
- Light / Dark Theme
- JavaScript UI
- Components (Navbar, Sidebar, Cards, Modal)

### 👨‍💻 Friend (Backend)

সে কাজ করবে:

- PHP
- MySQL
- Authentication
- API
- File Upload
- Admin Approval
- Quiz Logic
- Notification Logic

---

## Main Structure

```text
DIU Study Hub — Student Learning Platform/
│
├── public/        → Frontend (UI + pages)
├── app/           → Backend logic
├── api/           → API endpoints
├── config/        → Configuration
├── database/      → SQL files
├── storage/       → Uploaded files
└── tests/
```

---

# Frontend (তোমার কাজ)

সব UI code থাকবে `public/` এর ভিতরে।

```text
public/
├── index.php
├── login.php
├── register.php
├── assets/
├── components/
└── pages/
```

### CSS কোথায় লিখবে?

- `public/assets/css/app.css` → main styles
- `public/assets/css/components.css` → reusable components
- `public/assets/css/responsive.css` → responsive styles
- `public/assets/css/pages/dashboard.css` → dashboard only

### JS কোথায় লিখবে?

- `public/assets/js/app.js`
- `public/assets/js/theme.js`
- `public/assets/js/navigation.js`
- `public/assets/js/search.js`

### Components কোথায়?

- `public/components/navbar.php`
- `public/components/sidebar.php`
- `public/components/footer.php`

---

# Backend (Friend-এর কাজ)

সব backend logic থাকবে `app/` এর ভিতরে।

```text
app/
├── Controllers/
├── Models/
├── Services/
├── Middleware/
└── Helpers/
```

### Controller

Request handle করবে।

### Model

Database query করবে।

### Service

Business logic থাকবে।

### Middleware

Login / Admin check করবে।

---

# API

Frontend কখনও সরাসরি database এ যাবে না।

```text
api/
├── auth/
├── courses/
├── notes/
├── quiz/
└── community/
```

Example:

- `api/auth/login.php`
- `api/courses/list.php`
- `api/notes/upload.php`

---

# Database

```text
database/
├── schema.sql
└── seed.sql
```

- `schema.sql` → tables
- `seed.sql` → demo data

---

# Storage

Uploaded files এখানে থাকবে:

```text
storage/uploads/notes/
storage/uploads/profiles/
```

⚠️ GitHub এ upload করবে না।

---

# Daily Workflow

## Frontend

```bash
git pull
# design/code
git add .
git commit -m "Frontend: dashboard cards"
git push
```

## Backend

```bash
git pull
# php/api work
git add .
git commit -m "Backend: notes upload api"
git push
```

---

# Integration Rule

Frontend এ dummy data ব্যবহার করো।

Example:

```js
const courses = [
  { code: "SE221", title: "Software Engineering" }
];
```

Backend ready হলে API connect করবে।

---

# VS Code

Open this folder:

```text
DIU Study Hub — Student Learning Platform
```

Extensions:

- Prettier
- PHP Intelephense
- Live Server (optional)

---

# First Milestone

## Frontend

- Navbar
- Sidebar
- Dashboard
- Courses
- Notes
- Dark mode

## Backend

- Login API
- Register API
- Course API
- Notes API
- Upload API

---

# Important Rule

### তুমি touch করবে না

- app/
- api/
- config/
- database/

### Friend touch করবে না

- public/assets/css/
- public/assets/js/
- public/components/
- public/pages/

---

# Start Project

## Frontend

```bash
cd public
```

## Backend

Project root এ কাজ করবে।

---

Good luck 🚀
