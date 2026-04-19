# Cambodia Travel Explorer


[![Laravel](https://img.shields.io/badge/Laravel-13.1-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

A comprehensive travel platform for exploring the Kingdom of Cambodia. Discover beautiful destinations, plan your trips, and share your experiences with fellow travelers.

## ✨ Features

### For Travelers
- **Explore Destinations** - Browse through curated destinations across Cambodia
- **Advanced Search & Filters** - Filter by province and category
- **Trip Planning** - Create and organize personalized trip itineraries
- **Favorites System** - Save your favorite places
- **Reviews & Ratings** - Share your experience with 1-5 star ratings
- **User Profiles** - Manage account and track activity

### For Administrators
- **Admin Dashboard** - Platform statistics overview
- **Place Management** - Full CRUD operations for destinations
- **Image Management** - Upload and manage multiple place images
- **User Management** - View and manage user accounts

### General
- **Fully Responsive** - Works on all devices
- **Modern UI** - Clean design with smooth interactions
- **Role-Based Authentication** - Admin and user roles
- **Image Uploads** - Multiple images per place

## 🛠 Tech Stack

### Backend
- **Framework:** Laravel 13.1
- **PHP:** 8.4+
- **Authentication:** Laravel Fortify
- **Authorization:** Spatie Laravel Permission
- **Database:** MySQL 

### Frontend
- **CSS:** Tailwind CSS 3.0
- **JavaScript:** Alpine.js 3.x (for interactivity)
- **Icons:** Font Awesome 6.4
- **Build Tool:** Vite


## 🚀 Quick Setup

```bash
# 1. Clone repository
git clone https://github.com/ChannimEY/Camtrip-EYChannim.git
cd Camtrip-EYChannim

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env file
# (Update DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# 5. Run migrations and seeders
php artisan migrate --seed

# 6. Create storage symlink
php artisan storage:link

# 7. Build frontend assets
npm run build

# 8. Start development server
composer run dev
```

Visit `http://localhost:8000`

---

## 📖 Detailed Installation

### Step 1: Clone Repository

```bash
git clone https://github.com/ChannimEY/Camtrip-EYChannim.git
cd Camtrip-EYChannim
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

This will install all required PHP packages including:
- Laravel Framework
- Laravel Fortify (authentication)
- Spatie Laravel Permission (roles & permissions)
- And other dependencies

### Step 3: Install JavaScript Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

1. Copy the example environment file:
   ```bash
   cp .env.example .env
   ```

2. Generate the application key:
   ```bash
   php artisan key:generate
   ```

3. Edit `.env` file and configure your database:

   ```env
   # Application
   APP_NAME="Cambodia Travel Explorer"
   APP_ENV=local
   APP_KEY=base64:your-generated-key
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   # Database
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cambodia_travel_explorer
   DB_USERNAME=root
   DB_PASSWORD=

   # Mail (optional - for email notifications)
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=
   MAIL_PASSWORD=
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="noreply@cambodiatravelexplorer.com"
   ```

### Step 5: Database Setup

1. Create a new database (MySQL example):
   ```sql
   CREATE DATABASE cambodia_travel_explorer;
   ```

2. Run migrations:
   ```bash
   php artisan migrate
   ```

3. Seed the database with sample data:
   ```bash
   php artisan db:seed
   ```

   **Seeded data includes:**
   - Admin user: `admin@example.com` / `password`
   - Regular user: `user@example.com` / `password`
   - 8 sample places with images
   - Roles: admin, user

### Step 6: Storage Configuration

Create a symbolic link for file uploads:

```bash
php artisan storage:link
```

This creates `public/storage` → `storage/app/public`

### Step 7: Build Frontend Assets

**For production:**
```bash
npm run build
```

**For development (with hot reloading):**
```bash
npm run dev
```

### Step 8: Start the Application

**Using Laravel's built-in server:**
```bash
php artisan serve
```

**Or use the all-in-one development command:**
```bash
composer run dev
```

This starts:
- Laravel server on `http://localhost:8000`
- Vite dev server with HMR
- Queue listener
- Log viewer (Pail)

Visit: `http://localhost:8000`

---

## ⚙️ Configuration

### Mail Setup (Optional)

To enable email notifications, configure your mail driver in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@cambodiatravelexplorer.com"
MAIL_FROM_NAME="${APP_NAME}"
```

For testing, use [Mailtrap](https://mailtrap.io) or [MailHog](https://github.com/mailhog/MailHog).

### File Uploads

Place images are stored in `storage/app/public/places/`. The storage link (`public/storage`) must exist.

Maximum file size: 2MB per image  
Allowed formats: JPEG, PNG, JPG, GIF

---

## 📖 Usage Guide

### Getting Started

1. **Register** - Create a new account at `/register`
2. **Login** - Use your credentials at `/login`
3. **Explore** - Browse destinations on the home page or `/explore`
4. **Search & Filter** - Use province and category filters
5. **View Details** - Click any place to see full info, photos, reviews
6. **Add to Favorites** - Heart icon on any place
7. **Create Trips** - Organize places into itineraries

### User Dashboard (Profile)

Access your profile at `/profile`:

- View your statistics (favorites, reviews, trips count)
- Edit your name and email
- See recent activity (recent reviews)
- Quick links to favorites and trips
- Logout button

### Favorites

- Visit `/favorites` to see all saved places
- Click the heart icon on any place card to toggle favorite status

### Trips

1. Go to `/trips`
2. Click "Create New Trip"
3. Add places from the explore page (click "Add to Trip")
4. Organize your itinerary with notes

### Reviews

- Must be logged in to write reviews
- Rate 1-5 stars and optionally add a comment
- Delete your own reviews anytime

---

## 🔐 Admin Access

### Default Admin Credentials

After running `php artisan db:seed`:

```
Email: admin@example.com
Password: password
```

**Important:** Change the admin password after first login!

### Admin Dashboard Features

Access at `/admin`:

1. **Dashboard Overview**
   - Total users count
   - Total places count
   - Total reviews count
   - Top 5 popular places

2. **Manage Places** (`/admin/places`)
   - Create new places (with multiple image uploads)
   - Edit existing places (name, description, location, category)
   - Delete places (cascades to images)
   - Delete individual images

3. **Manage Users** (`/admin/users`)
   - View all registered users
   - Edit user name, email, and role
   - Delete non-admin users

### Creating Additional Admins

1. Go to `/admin/users`
2. Click edit on any user
3. Change role to "Admin"
4. Save

The user now has full admin access.

---

## 🗄️ Database Schema

### Tables

- **users** - User accounts (with Spatie roles)
- **places** - Destinations
- **place_images** - Multiple images per place
- **reviews** - User reviews with ratings
- **favorites** - Saved places by users
- **trips** - User trip itineraries
- **trip_items** - Places within trips
- **model_has_roles** - Spatie permissions (many-to-many)
- **roles** - Spatie role definitions
- **permissions** - Spatie permission definitions
- **model_has_permissions** - Spatie permission assignments

### Key Relationships

- User has many Reviews, Favorites, Trips
- Place has many Images, Reviews, Favorites, TripItems
- Trip belongs to User, has many TripItems
- TripItem belongs to Trip and Place

---

## 🎨 UI Components

### Navigation
- **Desktop:** Top navbar with dropdown user menu
- **Mobile:** Hamburger menu with full navigation

### Dropdown User Menu
- Click username to reveal options
- Smooth Alpine.js animations
- Shows user initials, name, role
- Links: Profile, Favorites, Trips, Admin (if applicable), Logout

### Profile Page (`/profile`)
- Header card with avatar and stats
- Editable profile form (name, email)
- Activity feed
- Quick action cards

### Admin Panel (`/admin`)
- Full-width sidebar
- Dashboard with statistics cards
- Data tables with pagination
- CRUD forms for places and users
- Image preview and management

---

## 🐛 Troubleshooting

### Common Issues

**1. "Class 'ProfileController' does not exist"**
```bash
composer dump-autoload
php artisan cache:clear
```

**2. Storage link missing / images not showing**
```bash
php artisan storage:link
```
Ensure `public/storage` exists and points to `storage/app/public`

**3. Permission denied when uploading images**
```bash
chmod -R 775 storage/app/public
```

**4. Cache issues**
```bash
php artisan optimize:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
```

**5. Migration fails (table already exists)**
```bash
php artisan migrate:fresh --seed
# WARNING: This drops all tables and reseeds
```

**6. Dropdown menu not working**
- Ensure Alpine.js is loaded (check browser console)
- Verify no JavaScript errors in console
- Clear view cache: `php artisan view:clear`

**7. Admin redirect not working**
- Verify admin user has `admin` role in database:
  ```sql
  SELECT * FROM model_has_roles WHERE model_id = 1;
  ```
- Check `FortifyServiceProvider` is registered in `bootstrap/providers.php`

---


## 🔒 Security

### Features
- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection through Blade templating
- Bcrypt password hashing
- Role-based access control (Spatie Permission)
- Input validation and sanitization

---


## 📞 Contact

### Project Maintainer
- **Name:** EY Channim
- **Email:** channimey1@gmail.com
- **GitHub:** [@ChannimEY](https://github.com/ChannimEY)

---

## 🙏 Acknowledgments

- **Laravel Framework** - Exceptional PHP framework
- **Tailwind CSS** - Beautiful, fast styling
- **Font Awesome** - Comprehensive icon library
- **Alpine.js** - Lightweight interactivity
- **Spatie** - Excellent Laravel packages
- **The Kingdom of Cambodia** - Beautiful inspiration

---

<div align="center">
Made with ❤️ in Cambodia<br>
© 2026 Cambodia Travel Explorer. All rights reserved.
</div>
