# Blogify — Full Stack Blog Application

A modern full-stack Blog Application built using Laravel, Vue.js, MySQL, and Tailwind CSS.

This project includes:

- User Authentication
- Admin Panel
- Blog CRUD System
- Public Blog Homepage
- User-based Post Ownership
- Modern Premium UI
- REST API Architecture

---

# 🚀 Tech Stack

## Backend
- Laravel 13
- PHP 8.5
- REST API
- MySQL
- XAMPP

## Frontend
- Vue 3
- Vue Router
- Axios
- Tailwind CSS
- Vue Toastification

---

# 📂 Project Structure

## Backend (blog-api)

```bash
blog-api/
├── app/
├── routes/
├── database/
├── app/Models/
├── app/Http/Controllers/Api/
└── bootstrap/
```

## Frontend (blog-frontend)

```bash
blog-frontend/
├── src/
│   ├── components/
│   ├── views/
│   ├── router/
│   ├── services/
│   └── App.vue
```

---

# ⚙️ Features

# 👤 User Features

- Register Account
- Login System
- Create Blog Posts
- View Blog Posts
- Read Full Blog Details
- View Author Name & Email
- Modern UI Experience

---

# 🛠 Admin Features

- Admin Login
- Admin Dashboard
- Create Posts
- Edit Posts
- Delete Posts
- Manage All Blogs

---

# 🎨 UI/UX Features

- Premium SaaS-style UI
- Glassmorphism Effects
- Smooth Hover Animations
- Gradient Backgrounds
- Toast Notifications
- Responsive Layout
- Card-based Design
- Modern Navbar

---

# 🗄 Database Structure

## Users Table

| Column | Type |
|---|---|
| id | bigint |
| name | string |
| email | string |
| password | string |
| timestamps | timestamps |

---

## Admins Table

| Column | Type |
|---|---|
| id | bigint |
| name | string |
| email | string |
| password | string |
| timestamps | timestamps |

---

## Posts Table

| Column | Type |
|---|---|
| id | bigint |
| title | string |
| content | text |
| user_id | foreignId |
| timestamps | timestamps |

---

# 🔗 API Endpoints

## User Authentication

### Register

```http
POST /api/register
```

### Login

```http
POST /api/login
```

---

## Admin Authentication

### Admin Login

```http
POST /api/admin/login
```

---

## Posts

### Get All Posts

```http
GET /api/posts
```

### Create Post

```http
POST /api/posts
```

### Get Single Post

```http
GET /api/posts/{id}
```

### Update Post

```http
PUT /api/posts/{id}
```

### Delete Post

```http
DELETE /api/posts/{id}
```

---

# 🧠 Authentication Logic

## User Authentication

Users register and login using email/password.

A token is generated using:

```php
base64_encode($user->email)
```

The token is stored in:

```javascript
localStorage.setItem("user_token", token)
```

---

## Admin Authentication

Admins login separately.

Admin token is stored using:

```javascript
localStorage.setItem("admin_token", token)
```

---

# 🔄 Frontend Routes

| Route | Purpose |
|---|---|
| `/` | Homepage |
| `/register` | User Registration |
| `/login` | User Login |
| `/create` | Create Blog |
| `/post/:id` | Blog Details |
| `/admin` | Admin Login |
| `/dashboard` | Admin Dashboard |

---

# 🧱 Important Components

## Components
- Navbar.vue
- PostForm.vue
- PostList.vue

## Views
- Home.vue
- CreatePost.vue
- PostDetail.vue
- Register.vue
- UserLogin.vue
- AdminLogin.vue
- AdminDashboard.vue

---

# 🧪 How to Run the Project

# Backend Setup

## 1. Navigate to backend

```bash
cd blog-api
```

## 2. Install dependencies

```bash
composer install
```

## 3. Configure `.env`

```env
DB_DATABASE=blog_db
DB_USERNAME=root
DB_PASSWORD=
```

## 4. Run migrations

```bash
php artisan migrate
```

## 5. Start Laravel server

```bash
php artisan serve
```

---

# Frontend Setup

## 1. Navigate to frontend

```bash
cd blog-frontend
```

## 2. Install dependencies

```bash
npm install
```

## 3. Start Vue server

```bash
npm run dev
```

---

# 🔐 Admin Credentials

```text
Email: admin@example.com
Password: 123456
```

---

# 🎯 Future Improvements

- JWT Authentication
- Image Uploads
- Categories & Tags
- Rich Text Editor
- Search Functionality
- Dark Mode
- Profile Pages
- Comments System
- Like/Bookmark System
- User-specific Dashboards

---

# 📸 UI Philosophy

This project follows a modern UI approach inspired by:

- SaaS Dashboards
- Minimalist Design
- Glassmorphism
- Clean Typography
- Soft Color Palettes

Focus was placed heavily on:
- User Experience
- Visual Hierarchy
- Professional Look & Feel

---

# 🧑‍💻 Author

Developed by:
**Hamdan**

---

# 📄 License

This project is for educational and portfolio purposes.

