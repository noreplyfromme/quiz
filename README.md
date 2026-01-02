# 🎯 Laravel Quiz Application

A production-ready online quiz web application built with Laravel, featuring timed gameplay, automatic scoring, admin management, and advanced analytics.

## ✨ Features

### Core Functionality
- ⏱️ **30-Second Timer**: JavaScript countdown with auto-submit on timeout
- 🎲 **Random Questions**: Database-stored or dynamically generated arithmetic questions
- 📊 **Automatic Scoring**: Real-time score calculation and validation
- 🏆 **Leaderboard**: Top 100 scores with category and difficulty filtering
- 📈 **Progress Tracking**: Visual progress indicators and detailed results

### Admin Panel
- 📝 **Question Management**: Full CRUD operations with search and filters
- 📤 **Bulk Upload**: CSV import with template download
- 📚 **Category Management**: Create, edit, and organize quiz categories
- 📊 **Analytics Dashboard**: Visual charts and statistics
- 👥 **User Management**: View top scorers and quiz sessions

### Advanced Features
- 🎚️ **Difficulty Levels**: Easy, Medium, Hard
- 🗂️ **Categories**: Mathematics, Science, History, Geography, General Knowledge
- 🔢 **Dynamic Questions**: Automatic arithmetic question generation
- 👤 **Guest Support**: Take quizzes without login
- 📱 **Responsive Design**: Beautiful TailwindCSS with glassmorphism effects

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js 16+ (for assets)

### Installation

1. **Navigate to project directory**
   ```bash
   cd c:\Quiz
   ```

2. **Configure database**
   - Create MySQL database: `quiz_app`
   - Update `.env` file with database credentials

3. **Run migrations and seed data**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Start development server**
   ```bash
   php artisan serve
   ```

5. **Access the application**
   - Quiz: http://127.0.0.1:8000
   - Admin: http://127.0.0.1:8000/admin/dashboard

## 🔐 Default Credentials

**Admin Account**
- Email: `admin@quiz.com`
- Password: `password`

**Test User**
- Email: `user@quiz.com`
- Password: `password`

## 📚 Documentation

- **[Installation Guide](INSTALLATION.md)** - Detailed setup instructions
- **[Walkthrough](walkthrough.md)** - Feature demonstration and verification
- **[Implementation Plan](implementation_plan.md)** - Technical architecture

## 🎮 How to Use

### Taking a Quiz
1. Visit http://127.0.0.1:8000/quiz/start
2. Select category (optional), difficulty (optional), and number of questions
3. Click "Start Quiz"
4. Answer questions within 30 seconds each
5. View detailed results with score breakdown

### Admin Panel
1. Login at http://127.0.0.1:8000/login with admin credentials
2. Access dashboard at http://127.0.0.1:8000/admin/dashboard
3. Manage questions, categories, and view analytics

## 🗄️ Database Schema

- **categories** - Quiz categories
- **questions** - Question bank with 4 options each
- **quiz_sessions** - Track quiz attempts and scores
- **user_answers** - Individual question responses
- **users** - User accounts with admin/user roles

## 🎨 Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + TailwindCSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **JavaScript**: Vanilla JS for timer functionality

## 📊 Seeded Data

- ✅ 5 Categories
- ✅ 28 Sample Questions (across all categories and difficulty levels)
- ✅ 2 User Accounts (admin + test user)

## 🛠️ Project Structure

```
c:\Quiz\
├── app/
│   ├── Http/Controllers/
│   │   ├── QuizController.php
│   │   └── Admin/
│   │       ├── AdminDashboardController.php
│   │       ├── AdminQuestionController.php
│   │       └── AdminCategoryController.php
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Question.php
│   │   ├── QuizSession.php
│   │   └── UserAnswer.php
│   └── Services/
│       └── QuestionGeneratorService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── quiz/
│       │   ├── start.blade.php
│       │   ├── question.blade.php
│       │   ├── end.blade.php
│       │   └── leaderboard.blade.php
│       └── admin/
│           ├── dashboard.blade.php
│           ├── questions/
│           ├── categories/
│           └── analytics.blade.php
└── routes/
    └── web.php
```

## 🔧 Configuration

### Change Quiz Settings
Edit `app/Http/Controllers/QuizController.php` to modify:
- Timer duration (default: 30 seconds)
- Question limits (default: 1-50)
- Randomization logic

### Bulk Upload Format
CSV format for question import:
```csv
category_id,question_text,option_a,option_b,option_c,option_d,correct_answer,difficulty_level
1,"What is 2 + 2?","3","4","5","6","B","easy"
```

## 🎯 Routes

### Public Routes
- `GET /quiz/start` - Quiz configuration page
- `POST /quiz/initiate` - Start quiz session
- `GET /quiz/question` - Display current question
- `POST /quiz/answer` - Submit answer
- `GET /quiz/end` - View results
- `GET /quiz/leaderboard` - View leaderboard

### Admin Routes (Protected)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/questions` - Question management
- `GET /admin/categories` - Category management
- `GET /admin/analytics` - Analytics dashboard

## 📝 License

This project is open-source and available for educational purposes.

## 🙏 Credits

Built with Laravel 11, TailwindCSS, and Laravel Breeze.

---

**Ready to test your knowledge?** Start the server and visit http://127.0.0.1:8000 🚀
