# Cambodia Travel Explorer

[![Laravel](https://img.shields.io/badge/Laravel-13.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

A comprehensive travel platform for exploring the Kingdom of Cambodia. Discover beautiful destinations, plan your trips, and share your experiences with fellow travelers.

## 📋 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Tech Stack](#-tech-stack)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [Database Schema](#-database-schema)
- [API Routes](#-api-routes)
- [Project Structure](#-project-structure)
- [Contributing](#-contributing)
- [Security](#-security)
- [License](#-license)
- [Contact](#-contact)

## ✨ Features

### For Travelers

- **Explore Destinations** - Browse through 500+ destinations across all 24 provinces of Cambodia
- **Advanced Search** - Filter places by province, category, and keywords
- **Trip Planning** - Create and organize personalized trip itineraries
- **Favorites** - Save your favorite places for easy access
- **Reviews & Ratings** - Read and write reviews to help other travelers
- **User Profiles** - Manage your account and track your travel history

### For Administrators

- **Admin Dashboard** - Comprehensive overview of platform statistics
- **Place Management** - Add, edit, and delete destinations
- **Image Management** - Upload and manage place images
- **User Management** - Monitor and manage user accounts

### General

- **Responsive Design** - Seamless experience across all devices
- **Modern UI/UX** - Beautiful, intuitive interface with smooth animations
- **Secure Authentication** - User registration and login with role-based access
- **Contact System** - Easy communication with the support team
- **About Us** - Learn about the platform and our mission

## 📸 Screenshots

### Home Page

Discover featured destinations and start your journey.

### Explore Page

Browse and filter through all available destinations.

### Place Details

View detailed information, photos, and reviews for each destination.

### Trip Planner

Create and organize your perfect Cambodian adventure.

## 🛠 Tech Stack

### Backend

- **Framework:** Laravel 13.0
- **Language:** PHP 8.3
- **Database:** MySQL/PostgreSQL
- **Authentication:** Laravel Sanctum

### Frontend

- **CSS Framework:** Tailwind CSS 3.0
- **JavaScript:** Vanilla JS with Vite
- **Icons:** Font Awesome 6.4
- **Fonts:** Inter (Google Fonts)

### Development Tools

- **Package Manager:** Composer, npm
- **Testing:** Pest PHP
- **Code Style:** Laravel Pint
- **Build Tool:** Vite

## 📦 Requirements

- PHP 8.3 or higher
- Composer
- Node.js 18+ and npm
- MySQL 8.0+ or PostgreSQL 13+
- Web server (Apache/Nginx)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/cambodia-travel-explorer.git
cd cambodia-travel-explorer
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Edit the `.env` file and update the database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cambodia_travel_explorer
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders

```bash
# Run database migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 6. Build Assets

```bash
# Build for production
npm run build

# Or run in development mode
npm run dev
```

### 7. Start the Server

```bash
# Start Laravel development server
php artisan serve

# Or use the development script for all services
composer run dev
```

The application will be available at `http://localhost:8000`

## ⚙️ Configuration

### Mail Configuration

Update the following in your `.env` file to enable email notifications:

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

### Storage Configuration

For file uploads, configure the storage link:

```bash
php artisan storage:link
```

## 📖 Usage

### User Registration

1. Navigate to `/register`
2. Fill in your details (name, email, password)
3. Verify your email (if configured)
4. Start exploring!

### Exploring Destinations

1. Visit the home page or click "Explore" in the navigation
2. Use filters to narrow down your search
3. Click on any destination to view details
4. Add places to your favorites or trips

### Creating a Trip

1. Log in to your account
2. Navigate to "My Trips"
3. Click "Create New Trip"
4. Add destinations from the explore page
5. Organize your itinerary

### Admin Access

1. Register a new account
2. Update the user's role to 'admin' in the database
3. Access the admin dashboard at `/admin`

## 🗄 Database Schema

### Users Table

- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - User role (user/admin)
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp

### Places Table

- `id` - Primary key
- `name` - Place name
- `description` - Detailed description
- `province` - Province location
- `category` - Place category
- `address` - Physical address
- `latitude` - GPS latitude
- `longitude` - GPS longitude
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Place Images Table

- `id` - Primary key
- `place_id` - Foreign key to places
- `image_path` - Path to image file
- `is_primary` - Primary image flag
- `created_at` - Creation timestamp

### Reviews Table

- `id` - Primary key
- `user_id` - Foreign key to users
- `place_id` - Foreign key to places
- `rating` - Rating (1-5)
- `comment` - Review text
- `created_at` - Review timestamp
- `updated_at` - Last update timestamp

### Favorites Table

- `id` - Primary key
- `user_id` - Foreign key to users
- `place_id` - Foreign key to places
- `created_at` - Favorited timestamp

### Trips Table

- `id` - Primary key
- `user_id` - Foreign key to users
- `name` - Trip name
- `description` - Trip description
- `start_date` - Trip start date
- `end_date` - Trip end date
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Trip Items Table

- `id` - Primary key
- `trip_id` - Foreign key to trips
- `place_id` - Foreign key to places
- `day_number` - Day in itinerary
- `notes` - Additional notes
- `created_at` - Creation timestamp

## 🛣 API Routes

### Public Routes

| Method | URI               | Name           | Description          |
| ------ | ----------------- | -------------- | -------------------- |
| GET    | `/`               | home           | Home page            |
| GET    | `/explore`        | explore        | Explore destinations |
| GET    | `/places/{place}` | places.show    | View place details   |
| GET    | `/about`          | about          | About us page        |
| GET    | `/contact`        | contact        | Contact page         |
| POST   | `/contact`        | contact.submit | Submit contact form  |

### Authentication Routes

| Method | URI         | Name     | Description          |
| ------ | ----------- | -------- | -------------------- |
| GET    | `/login`    | login    | Login page           |
| POST   | `/login`    | -        | Process login        |
| GET    | `/register` | register | Registration page    |
| POST   | `/register` | -        | Process registration |
| POST   | `/logout`   | logout   | Logout user          |

### Protected Routes (Authenticated Users)

| Method | URI                                | Name               | Description            |
| ------ | ---------------------------------- | ------------------ | ---------------------- |
| GET    | `/favorites`                       | favorites.index    | View favorites         |
| POST   | `/favorites/{place}`               | favorites.toggle   | Toggle favorite        |
| POST   | `/places/{place}/reviews`          | reviews.store      | Add review             |
| DELETE | `/places/{place}/reviews/{review}` | reviews.destroy    | Delete review          |
| GET    | `/trips`                           | trips.index        | View trips             |
| POST   | `/trips`                           | trips.store        | Create trip            |
| GET    | `/trips/{trip}`                    | trips.show         | View trip details      |
| DELETE | `/trips/{trip}`                    | trips.destroy      | Delete trip            |
| POST   | `/trips/{trip}/items`              | trips.items.add    | Add place to trip      |
| DELETE | `/trips/{trip}/items/{item}`       | trips.items.remove | Remove place from trip |

### Admin Routes

| Method | URI                          | Name                | Description       |
| ------ | ---------------------------- | ------------------- | ----------------- |
| GET    | `/admin`                     | admin.dashboard     | Admin dashboard   |
| GET    | `/admin/places`              | admin.places        | Manage places     |
| GET    | `/admin/places/create`       | admin.places.create | Create place form |
| POST   | `/admin/places`              | admin.places.store  | Store new place   |
| GET    | `/admin/places/{place}/edit` | admin.places.edit   | Edit place form   |
| PUT    | `/admin/places/{place}`      | admin.places.update | Update place      |
| DELETE | `/admin/places/{place}`      | admin.places.delete | Delete place      |
| DELETE | `/admin/images/{image}`      | admin.images.delete | Delete image      |

## 📁 Project Structure

```
cambodia-travel-explorer/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── AuthController.php
│   │   │   ├── FavoriteController.php
│   │   │   ├── HomeController.php
│   │   │   ├── ReviewController.php
│   │   │   └── TripController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── Favorite.php
│   │   ├── Place.php
│   │   ├── PlaceImage.php
│   │   ├── Review.php
│   │   ├── Trip.php
│   │   ├── TripItem.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── favorites/
│       ├── layouts/
│       ├── places/
│       ├── trips/
│       ├── about.blade.php
│       ├── contact.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
├── public/
│   └── images/
├── tests/
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## 🤝 Contributing

We welcome contributions from the community! Here's how you can help:

### Getting Started

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines

- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add tests for new features
- Update documentation as needed
- Ensure all tests pass before submitting

### Reporting Issues

- Use the GitHub issue tracker
- Provide detailed reproduction steps
- Include error messages and screenshots
- Specify your environment (PHP version, OS, etc.)

## 🔒 Security

If you discover any security vulnerabilities, please email security@cambodiatravelexplorer.com instead of using the issue tracker.

### Security Features

- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Password hashing using bcrypt
- Role-based access control
- Input validation and sanitization

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Contact

### Project Maintainer

- **Name:** EY Channim
- **Email:** channimey1@gmail.com
- **GitHub:** [@ChannimEY](https://github.com/ChannimEY)

### Support

- **Email:** support@cambodiatravelexplorer.com
- **Website:** [cambodiatravelexplorer.com](https://cambodiatravelexplorer.com)

### Social Media

- **Facebook:** [Cambodia Travel Explorer](https://facebook.com/cambodiatravelexplorer)
- **Twitter:** [@CamTravelExp](https://twitter.com/CamTravelExp)
- **Instagram:** [@cambodiatravelexplorer](https://instagram.com/cambodiatravelexplorer)

## 🙏 Acknowledgments

- Laravel Framework for the robust backend foundation
- Tailwind CSS for the beautiful, responsive design
- Font Awesome for the comprehensive icon library
- All contributors who have helped shape this project
- The beautiful Kingdom of Cambodia for inspiration

---

<p align="center">
Made with ❤️ in Cambodia<br>
© 2026 Cambodia Travel Explorer. All rights reserved.
</p>
