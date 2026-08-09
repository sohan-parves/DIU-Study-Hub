# DIU Study Hub — Student Learning Platform

Frontend এবং Backend একই project folder-এর ভিতরে থাকবে, কিন্তু কাজ আলাদা করে ভাগ করা হয়েছে যাতে দুইজন সহজে **parallel এ কাজ করতে পারে** এবং GitHub conflict কম হয়।

---

## 👥 Team Work

### 👨‍🎨 Sohan (Frontend)

তুমি কাজ করবে:

- Figma → HTML/CSS
- Responsive Design
- Light / Dark Theme
- JavaScript UI
- Components (Navbar, Sidebar, Cards, Modal)
- Page Layout
- User Experience (UX)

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
- Database Design

---

# 📁 Main Structure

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

# 🎨 Frontend (তোমার কাজ)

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

---

## 📄 CSS কোথায় লিখবে?

### `public/assets/css/variables.css`

- Colors
- Spacing
- Border Radius
- Shadows
- Typography variables

### `public/assets/css/reset.css`

- Browser default style reset

### `public/assets/css/app.css`

- Body
- Navbar
- Buttons
- Typography
- Global layout

### `public/assets/css/components.css`

- Cards
- Inputs
- Modals
- Toasts
- Dropdowns

### `public/assets/css/responsive.css`

- Mobile
- Tablet
- Desktop responsive code

### Page-specific CSS

- `dashboard.css`
- `courses.css`
- `notes.css`
- `quiz.css`
- `community.css`
- `profile.css`
- `admin.css`

---

## 📄 JS কোথায় লিখবে?

- `public/assets/js/app.js`
- `public/assets/js/theme.js`
- `public/assets/js/navigation.js`
- `public/assets/js/search.js`

---

## 🧩 Components কোথায়?

- `public/components/navbar.php`
- `public/components/sidebar.php`
- `public/components/footer.php`

---

# 📄 Frontend Pages

## Public Pages

- `index.php`
- `login.php`
- `register.php`

## Student Pages

- `pages/dashboard/index.php`
- `pages/courses/index.php`
- `pages/courses/view.php`
- `pages/notes/index.php`
- `pages/notes/view.php`
- `pages/exam-prep/index.php`
- `pages/quiz/index.php`
- `pages/community/index.php`
- `pages/my-notes/index.php`
- `pages/profile/index.php`

## Admin Pages

- `pages/admin/dashboard.php`

---

# 📝 Frontend Workflow (Step by Step)

### Step 1 — Open Figma

Check:

- Width
- Height
- Padding
- Gap
- Radius
- Colors

### Step 2 — Write HTML

```html
<div class="course-card">
  <h3>Database Systems</h3>
</div>
```

### Step 3 — Write CSS

```css
.course-card {
  background: var(--surface);
  border-radius: var(--radius-lg);
  padding: var(--space-5);
}
```

### Step 4 — Responsive

Write inside `responsive.css`.

---

# 🌙 Dark Mode

### variables.css

```css
:root {
  --bg: #f8fafc;
  --text: #0f172a;
}

body.dark {
  --bg: #0f172a;
  --text: #f8fafc;
}
```

### theme.js

```js
document.body.classList.toggle("dark");
```

---

# 📱 Responsive Breakpoints

```css
/* Tablet */
@media (max-width: 992px) {
}

/* Mobile */
@media (max-width: 576px) {
}
```

---

# ⚙️ Backend (Friend-এর কাজ)

সব backend logic থাকবে `app/` এর ভিতরে।

```text
app/
├── Controllers/
├── Models/
├── Services/
├── Middleware/
└── Helpers/
```

---

## 📌 Controller

Request handle করবে।

- Login
- Register
- Courses
- Notes
- Quiz

---

## 📌 Model

Database query করবে।

- User
- Course
- Note
- Quiz

---

## 📌 Service

Business logic থাকবে।

- Password hash
- File upload
- Note approval
- Quiz result

---

## 📌 Middleware

- Login check
- Admin permission check

---

# 🔌 API

Frontend কখনও সরাসরি database এ যাবে না।

```text
api/
├── auth/
├── courses/
├── notes/
├── quiz/
└── community/
```

### Example

- `api/auth/login.php`
- `api/courses/list.php`
- `api/notes/upload.php`

---

# 🗄️ Database

```text
database/
├── schema.sql
└── seed.sql
```

- `schema.sql` → tables
- `seed.sql` → demo data

---

# 📂 Storage

Uploaded files এখানে থাকবে:

```text
storage/uploads/notes/
storage/uploads/profiles/
```

⚠️ **GitHub এ upload করবে না।**

---

# 🔄 Request Flow

```text
Browser
   ↓
API
   ↓
Controller
   ↓
Service
   ↓
Model
   ↓
Database
   ↓
JSON Response
```

---

# 🔗 Integration Rule

Frontend এ শুরুতে **dummy data** ব্যবহার করো।

```js
const courses = [{ code: "SE221", title: "Software Engineering" }];
```

Backend ready হলে API connect করবে।

### API Example

```js
fetch("/api/courses/list.php")
  .then((res) => res.json())
  .then((data) => console.log(data));
```

---

# 💻 VS Code

Open this folder:

```text
DIU Study Hub — Student Learning Platform
```

### Recommended Extensions

- Prettier
- PHP Intelephense
- Live Server (optional)
- Error Lens

---

# 🚀 First Milestone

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

# 📅 First 7 Days Plan

## Frontend

- Day 1: Variables + Navbar
- Day 2: Dashboard Hero
- Day 3: Course Cards
- Day 4: Notes Section
- Day 5: Mobile Responsive
- Day 6: Dark Mode
- Day 7: Full Dashboard Polish

## Backend

- Day 1: Database Connection
- Day 2: Users Table
- Day 3: Login API
- Day 4: Register API
- Day 5: Course API
- Day 6: Notes API
- Day 7: Upload API

---

# 🔀 Daily Workflow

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

# ❌ Important Rule

## তুমি touch করবে না

- `app/`
- `api/`
- `config/`
- `database/`

## Friend touch করবে না

- `public/assets/css/`
- `public/assets/js/`
- `public/components/`
- `public/pages/`

---

# ▶️ Start Project

## Frontend

```bash
cd public
```

## Backend

Project root এ কাজ করবে।

---

# 🎯 Final Goal

Build a clean, responsive, and maintainable **DIU Study Hub** where:

- Students can browse courses
- Read notes
- Upload personal notes
- Take quizzes
- Prepare for exams
- Join community discussions
- Receive notifications
- Admin can review and publish notes

---

# 📌 Reminder for Beginners

- আগে **UI complete করো**
- তারপর **API connect করো**
- ছোট ছোট commit দাও
- প্রতিদিন GitHub এ push করো
- একে অপরের folder এ unnecessary change করো না

---

## 🚀 Good luck, Team DIU Study Hub!
