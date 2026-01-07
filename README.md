# PhotoSphere — Community Photo Gallery Platform
A robust photo-sharing platform built with object-oriented PHP, implementing advanced design patterns and database management.  
Developed as part of the **Advanced OOP & Design Patterns** training program.

---
## Table of Contents
- [Project Overview](#project-overview)
- [Learning Objectives](#learning-objectives)
- [Architecture & Design Patterns](#architecture--design-patterns)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Core Features](#core-features)
- [Technologies Used](#technologies-used)
- [Development Timeline](#development-timeline)
- [Installation & Setup](#installation--setup)
- [Testing](#testing)
- [Project Structure](#project-structure)
- [License](#license)

---

## Project Overview
**PhotoSphere** is a modern, community-driven photo gallery platform that demonstrates professional PHP development practices.  
The project showcases **object-oriented programming**, **design patterns**, **database abstraction**, and **clean architecture** principles.

This is a comprehensive backend system featuring user management, photo uploads, albums, tags, comments, and likes — all built with scalable, maintainable code following SOLID principles.

---

## Learning Objectives
### Day 3: Polymorphism & Repository Pattern
- Master **abstract classes** and **method overriding**
- Implement **polymorphic behavior** across user types
- Build **Repository Pattern** for data access abstraction
- Create **Factory Pattern** for object instantiation
- Design **interface-based** programming

### Day 4: Interfaces, Traits & Advanced Repositories
- Design **business interfaces** (Taggable, Commentable, Likeable)
- Implement **reusable traits** for common behaviors
- Build **advanced repository** operations with business logic
- Create **complex queries** with filtering and pagination
- Manage **many-to-many relationships**

---

## Architecture & Design Patterns

### Design Patterns Implemented
| Pattern | Purpose | Location |
|---------|---------|----------|
| **Repository** | Data access abstraction | `app/Repositories/` |
| **Factory** | User object creation | `app/Services/UserFactory.php` |
| **Singleton** | Database connection | `app/Config/Database.php` |
| **Trait** | Code reusability | `app/Traits/` |
| **Interface** | Contract definition | `app/Interfaces/` |

### Entity Hierarchy
```
User (Abstract)
├── BasicUser (10 uploads max)
├── ProUser (100 uploads, subscription)
├── Moderator (50 uploads, moderation)
└── Administrator (unlimited, full access)
```

### Interface Implementation
```
Photo implements Taggable, Commentable, Likeable
├── uses TaggableTrait
└── uses TimestampableTrait
```

---

## Database Schema

### Core Tables
- **user** — User accounts with role-based access
- **post** — Photo uploads with metadata
- **album** — Photo collections (user-owned)
- **tag** — Keyword taxonomy
- **comment** — User feedback system
- **likePost** — Social engagement tracking

### Relationships
- **album_photo** — Album ↔ Photo (many-to-many)
- **post_tag** — Post ↔ Tag (many-to-many)

### Business Rules
- Albums: Max 100 photos per album
- Privacy: Only ProUser+ can create private albums
- Uploads: Limits enforced by user role
- Tags: Case-insensitive, normalized
- Cascade: Album deletion removes relationships

---

## Screenshots
![Class Diagram](Preview/class-diagram.jpg)
![ERD Diagram](Preview/erd-diagram.png)
![Use Case Diagram](Preview/usecase-diagram.png)

---

## Core Features

### 1. **User Management System**
- **4 User Types** with distinct permissions
- **Role-based access control**
- **Subscription management** for premium users
- **Upload quotas** enforcement
- **Activity tracking** (last login, upload count)

### 2. **Photo Management**
- **CRUD operations** with validation
- **Tagging system** with autocomplete
- **Like/Comment** functionality
- **View tracking** and analytics
- **Metadata storage** (size, dimensions)

### 3. **Album System**
- **Create albums** with privacy settings
- **Add/remove photos** to albums
- **Maximum 100 photos** per album
- **Cover photo** selection
- **User ownership** validation

### 4. **Tag Repository**
- **Popular tags** with time periods
- **Tag search** with prefix matching
- **Tag statistics** (usage, trends)
- **Tag merging** for consolidation
- **Auto-update** usage counts

### 5. **Advanced Repositories**
- **Pagination** support
- **Filtering** by multiple criteria
- **Sorting** options
- **Aggregate queries** (counts, stats)
- **Lazy loading** for performance

---

## Technologies Used

### Backend
- **PHP 7.4+** — Object-oriented programming
- **MySQL 8.0** — Relational database
- **PDO** — Prepared statements, security

### Architecture
- **Namespaces** — PSR-4 autoloading
- **Type Declarations** — Strict typing
- **Interfaces** — Contract-driven design
- **Traits** — Horizontal code reuse
- **Abstract Classes** — Polymorphism

### Tools
- **Git** — Version control
- **MySQL Workbench** — Database design
- **VS Code** — Development environment

---

## Development Timeline

### Week 1: Foundation (Day 3)
**Duration**: 1 day  
**Focus**: Core OOP concepts
- ✅ Abstract User class
- ✅ 4 concrete user types
- ✅ Repository interface
- ✅ UserRepository implementation
- ✅ UserFactory pattern
- ✅ Comprehensive tests

### Week 2: Advanced Features (Day 4)
**Duration**: 1 day  
**Focus**: Interfaces & Repositories
- ✅ Business interfaces (Taggable, Commentable, Likeable)
- ✅ Reusable traits
- ✅ Photo entity with interfaces
- ✅ AlbumRepository with business logic
- ✅ TagRepository with search
- ✅ Database schema updates

---

## Installation & Setup

### Prerequisites
```bash
PHP >= 7.4
MySQL >= 8.0
```

### Step 1: Clone Repository
```bash
git clone https://github.com/kara7z/PHOTOSPHERE-Galerie-Photo-Communautaire.git
cd photosphere
```

### Step 2: Configure Database
Edit `app/Config/Database.php`:
```php
private const HOST = 'localhost';
private const DB_NAME = 'photosphere';
private const USERNAME = 'root';
private const PASSWORD = 'your_password';
```

### Step 3: Create Database
```bash
mysql -u root -p < photosphere_complete.sql
```

### Step 4: Verify Installation
```bash
php check_structure.php
```

### Step 5: Run Tests
```bash
# Test interfaces and traits
php test_interfaces_traits.php

# Test repositories
php test_repositories.php
```

---

## Testing

### Test Files
| File | Purpose |
|------|---------|
| `test_user_abstract.php` | Verify abstract class |
| `test_inheritance.php` | Test user hierarchy |
| `test_interfaces_traits.php` | Interface implementation |
| `test_repositories.php` | Repository operations |
| `tests/day3_tests.php` | Comprehensive Day 3 tests |

### Running Tests
```bash
# Quick tests
php test_interfaces_traits.php
php test_repositories.php

# Full test suite
php tests/day3_tests.php
```

### Expected Output
```
=== TEST INTERFACES AND TRAITS ===
✓ Taggable Interface: PASSED
✓ Commentable Interface: PASSED
✓ Likeable Interface: PASSED
✓ TimestampableTrait: PASSED
=== ALL TESTS PASSED ===
```

---

## Project Structure

```
photosphere/
├── app/
│   ├── Config/
│   │   └── Database.php              # Singleton DB connection
│   ├── Entities/
│   │   ├── User.php                  # Abstract base class
│   │   ├── BasicUser.php             # Concrete implementation
│   │   ├── ProUser.php               # Premium user
│   │   ├── Moderator.php             # Content moderator
│   │   ├── Administrator.php         # System admin
│   │   ├── Photo.php                 # Photo entity
│   │   └── Album.php                 # Album entity
│   ├── Interfaces/
│   │   ├── Taggable.php              # Tagging contract
│   │   ├── Commentable.php           # Comment contract
│   │   └── Likeable.php              # Like contract
│   ├── Traits/
│   │   ├── TaggableTrait.php         # Tag implementation
│   │   └── TimestampableTrait.php    # Timestamp tracking
│   ├── Repositories/
│   │   ├── RepositoryInterface.php   # CRUD contract
│   │   ├── UserRepository.php        # User data access
│   │   ├── AlbumRepository.php       # Album management
│   │   └── TagRepository.php         # Tag operations
│   └── Services/
│       └── UserFactory.php           # User creation
```

---

## API Examples

### Create User
```php
use App\Services\UserFactory;

$user = UserFactory::create(
    'premium',
    'john_doe',
    'john@example.com',
    'password123',
    'Professional photographer'
);
```

### Create Album
```php
$albumId = $albumRepo->createAlbum(
    userId: 1,
    title: 'Summer Vacation 2025',
    description: 'Photos from Greece',
    isPrivate: false
);
```

### Search Tags
```php
$tags = $tagRepo->searchTags('nat', 10);
// Returns: ['nature', 'national', 'natural']
```

---

## License
This project is for **educational purposes** as part of advanced PHP training.  
© 2026 **PhotoSphere**. All rights reserved.

---

## Acknowledgments
Special thanks to the training instructors for guidance on:
- Object-oriented design principles
- Design pattern implementation
- Database architecture
- Clean code practices

---

**Share. Connect. Inspire.**  
*PhotoSphere — where moments become memories.*