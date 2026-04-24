# MyBlog - Complete Blog Platform

## Overview
A fully-featured blog platform built with Laravel, featuring complete authentication, post management, likes, and comments functionality with modern UI/UX design.

## Features

### ✅ Authentication
- User registration with email verification
- Secure login/logout with session management
- Password hashing and CSRF protection
- Role-based access (user/admin)

### ✅ Post Management
- Create, read, update, delete posts
- Publish/draft status
- Author attribution
- Rich content editor

### ✅ Social Features
- Like/unlike posts
- Comment on posts
- Delete own comments
- View engagement metrics

### ✅ User Management
- User profiles
- User listing
- Post counts per user

## Quick Start

### 1. Run Migrations
```bash
cd MyBlog
php artisan migrate
```

### 2. Start Development Server
```bash
php artisan serve
```

### 3. Access Application
Visit `http://localhost:8000`

## Routes

### Authentication
- `GET /register` - Registration form
- `POST /register` - Register user
- `GET /login` - Login form
- `POST /login` - Login user
- `POST /logout` - Logout user

### Posts
- `GET /posts` - List all posts
- `GET /posts/create` - Create post form (auth required)
- `POST /posts` - Store new post (auth required)
- `GET /posts/{post}` - View single post
- `GET /posts/{post}/edit` - Edit post form (auth required)
- `PUT /posts/{post}` - Update post (auth required)
- `DELETE /posts/{post}` - Delete post (auth required)

### Interactions
- `POST /posts/{post}/like` - Like/unlike post (auth required)
- `POST /posts/{post}/comment` - Add comment (auth required)
- `DELETE /comments/{comment}` - Delete comment (auth required)

### Users
- `GET /users` - List all users

## File Structure

```
MyBlog/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php    # Authentication
│   │       ├── PostController.php    # Post + interactions
│   │       └── UserController.php    # User listing
│   └── Models/
│       ├── User.php                  # User model
│       ├── Post.php                  # Post model
│       ├── Like.php                  # Like model
│       └── Comment.php               # Comment model
├── resources/
│   └── views/
│       ├── login.blade.php           # Login form
│       ├── register.blade.php        # Registration form
│       ├── welcome.blade.php         # Home page
│       ├── User.blade.php            # User listing
│       ├── Layout.blade.php          # Main layout
│       ├── components/
│       │   └── navbar.blade.php      # Navigation
│       └── posts/
│           ├── index.blade.php       # Posts list
│           ├── create.blade.php      # Create post
│           ├── edit.blade.php        # Edit post
│           └── show.blade.php        # Single post
├── routes/
│   └── web.php                       # All routes
├── database/
│   └── migrations/
│       ├── 2014_10_12_000000_create_users_table.php
│       └── 2026_04_24_000000_add_role_and_tel_to_users_table.php
└── ...
```

## Design Features

- **Modern UI**: Gradient backgrounds, card layouts, rounded corners
- **Responsive**: Works on mobile, tablet, and desktop
- **Dark Mode**: Full dark theme support
- **Animations**: Hover effects, transitions, transforms
- **Typography**: Enhanced content display with custom styling

## Security

- Password hashing with `Hash::make()`
- CSRF protection on all forms
- Authorization checks for edit/delete operations
- Input validation on all forms
- Secure session management

## Technologies

- Laravel 10+
- Blade templating
- Tailwind CSS
- Eloquent ORM
- Laravel Auth

## Database Schema

### Users
- id, name, email, role, tel, email_verified_at, password, remember_token, timestamps

### Posts
- id, user_id, category_id, title, content, is_published, timestamps

### Likes
- id, user_id, post_id, timestamps

### Comments
- id, user_id, post_id, comment, timestamps

## License

MIT
