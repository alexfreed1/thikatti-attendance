# Unit Attendance Register System
## Thika Technical Training Institute

A complete attendance management system with Admin and Lecturer portals for tracking student attendance by lesson, unit, and week.

**Now powered by Supabase (PostgreSQL) and deployable on Render!**

---

## 🚀 Quick Start

### Option 1: Local Development with Supabase
1. Create a free Supabase account at [supabase.com](https://supabase.com)
2. Create a new project
3. Run the SQL schema (see Database Setup below)
4. Copy `.env.example` to `.env` and fill in your Supabase credentials
5. Install dependencies: `composer install`
6. Run PHP built-in server: `php -S localhost:8000`

### Option 2: Deploy to Render
1. Fork this repository to GitHub
2. Create a Supabase project and run the schema
3. Connect your repo to Render
4. Add environment variables from `.env.example`
5. Deploy!

---

## Features

### Admin Dashboard
- **Manage Students**: Add students and assign them to classes
- **Manage Classes**: Create classes and assign them to departments
- **Manage Units**: Add units and assign them to classes with trainers
- **Manage Trainers**: Create trainer accounts (each trainer is assigned to a department)
- **CSV Import**: Bulk import students and trainers
- **View Attendance**: Monitor all attendance records

### Lecturer Dashboard
- **Department Selection**: Required to select department before accessing dashboard
- **Class Selection**: View classes in selected department
- **Unit Selection**: View units assigned to the trainer for the selected class
- **Lesson Selection**: Choose from L1, L2, L3, L4
- **Week Selection**: Track attendance by week (1-52)
- **Mark Attendance**: Mark students as Present/Absent
- **View Attendance**: Check previous attendance records

### Student Portal
- **Self Registration**: Students can register using their admission number
- **View Attendance**: Check attendance percentage per unit
- **Dashboard**: Visual progress tracking with color-coded performance indicators

---

## Database Setup (Supabase)

### Step 1: Create Supabase Project
1. Go to [supabase.com](https://supabase.com) and sign up/login
2. Click "New Project"
3. Fill in project details:
   - **Name**: `thikatti-attendance`
   - **Database Password**: Choose a strong password (save this!)
   - **Region**: Choose closest to your users
4. Click "Create new project"

### Step 2: Run the Schema
1. In your Supabase dashboard, go to **SQL Editor** (left sidebar)
2. Click **"New Query"**
3. Copy the entire contents of `supabase_schema.sql`
4. Paste into the SQL Editor
5. Click **"Run"** or press `Ctrl+Enter`

### Step 3: Get Connection Details
1. Go to **Settings** (gear icon) → **Database**
2. Copy the **Connection string** (URI mode) or note:
   - **Host**: `db.xxxxx.supabase.co`
   - **Port**: `5432`
   - **Database**: `postgres`
   - **User**: `postgres`
   - **Password**: (your password from step 1)

---

## Configuration

### Environment Variables

Copy the example environment file:
```bash
cp .env.example .env
```

Edit `.env` with your Supabase credentials:
```env
# For Supabase (Recommended)
DATABASE_URL=postgresql://postgres:[YOUR-PASSWORD]@db.[YOUR-PROJECT-REF].supabase.co:5432/postgres

# Or individual settings
DB_HOST=db.xxxxx.supabase.co
DB_PORT=5432
DB_USER=postgres
DB_PASS=your_secure_password_here
DB_NAME=postgres

# SSL required for Supabase production
SUPABASE_DB_SSL=true

# Application Settings
APP_ENV=development
# Change to 'production' when deploying to Render
```

---

## Installation & Setup

### Local Development

#### Prerequisites
- PHP 8.0 or higher
- Composer
- Supabase account (free tier works)

#### Steps

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd "THIKATTI UNIT ATTENDANCE SYSTEM"
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Set up environment**
   ```bash
   cp .env.example .env
   # Edit .env with your Supabase credentials
   ```

4. **Run the application**
   ```bash
   php -S localhost:8000
   ```

5. **Access the application**
   - Open browser: `http://localhost:8000`

---

## Deploy to Render

### Step 1: Prepare Your Repository

1. **Initialize Git** (if not already done)
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   ```

2. **Push to GitHub**
   ```bash
   git remote add origin https://github.com/yourusername/thikatti-attendance.git
   git push -u origin main
   ```

### Step 2: Set Up Supabase

Follow the "Database Setup (Supabase)" section above to create your database.

### Step 3: Deploy on Render

1. **Create Render Account**
   - Go to [render.com](https://render.com)
   - Sign up with GitHub

2. **Create New Web Service**
   - Click **"New +"** → **"Web Service"**
   - Connect your GitHub repository
   - Configure:
     - **Name**: `thikatti-attendance`
     - **Region**: Choose closest to your users
     - **Branch**: `main`
     - **Root Directory**: Leave blank
     - **Runtime**: `PHP`
     - **Build Command**: `composer install --no-dev --optimize-autoloader`
     - **Start Command**: `php -S 0.0.0.0:$PORT -t ./`
     - **Instance Type**: Starter (Free)

3. **Add Environment Variables**
   Click **"Advanced"** and add these:
   ```
   DATABASE_URL=postgresql://postgres:[YOUR-PASSWORD]@db.[YOUR-PROJECT-REF].supabase.co:5432/postgres
   SUPABASE_DB_SSL=true
   APP_ENV=production
   SESSION_SECURE=false
   ```

4. **Deploy**
   - Click **"Create Web Service"**
   - Wait for deployment to complete (~2-5 minutes)
   - Your app will be live at `https://thikatti-attendance.onrender.com`

---

## Login Credentials

### Admin Portal
```
Username: admin
Password: admin123
```

### Lecturer Portals
```
Trainer 1:
  Username: john
  Password: john123
  Department: Electrical
  Units: EE101 (Circuit Theory), EE102 (Digital Systems)

Trainer 2:
  Username: mary
  Password: mary123
  Department: Mechanical
  Units: ME101 (Engineering Drawing)
```

### Student Login
Students must be registered by admin first, then can self-register with their admission number.

---

## Database Structure

### Tables

| Table | Purpose |
|-------|---------|
| `departments` | Store department names (Electrical, Mechanical, Civil) |
| `classes` | Store class names with department assignment |
| `students` | Store student details with class assignment |
| `units` | Store unit codes and titles |
| `trainers` | Store trainer accounts and departments |
| `class_units` | Map units to classes with trainer assignments |
| `attendance` | Record attendance (student, unit, trainer, lesson, date, status) |
| `admins` | Admin accounts |

---

## Seeded Data

### Departments
- Electrical
- Mechanical
- Civil

### Classes
- ELECT-1 (Electrical Department)
- ELECT-2 (Electrical Department)
- MECH-1 (Mechanical Department)

### Students
- Alice Mwangi (E001) - ELECT-1
- Brian Otieno (E002) - ELECT-1
- Catherine Njoroge (E003) - ELECT-2
- Daniel Kimani (M001) - MECH-1

### Units
- EE101: Circuit Theory
- EE102: Digital Systems
- ME101: Engineering Drawing

### Trainers
- John Trainer (john/john123) - Electrical Department
- Mary Trainer (mary/mary123) - Mechanical Department

---

## Usage Workflows

### Admin Workflow
1. Login at `/admin/login.php`
2. Choose a management option:
   - **Manage Students**: Add new students to classes or import via CSV
   - **Manage Classes**: Create classes and assign departments
   - **Manage Units**: Create units and assign them to classes/trainers
   - **Manage Trainers**: Create trainer accounts or import via CSV
   - **View Attendance**: Monitor all attendance records

### Lecturer Workflow
1. Login at `/lecturer/login.php`
2. Select your department
3. Select a class to view
4. Select a unit you teach
5. Choose a week (1-52)
6. Choose a lesson (L1, L2, L3, or L4)
7. Mark attendance for students (Present/Absent)
8. Click "Submit Attendance" to save

### Student Workflow
1. Go to `/student_login.php`
2. If first time: Click "Register" and fill in details
3. Login with admission number and password
4. View attendance dashboard with progress per unit

---

## File Structure

```
THIKATTI UNIT ATTENDANCE SYSTEM/
├── index.php                    # Home page with role selection
├── config.php                   # Database connection (PostgreSQL/PDO)
├── composer.json                # PHP dependencies
├── render.yaml                  # Render deployment config
├── supabase_schema.sql          # Database schema for Supabase
├── .env.example                 # Environment variables template
├── .gitignore                   # Git ignore rules
├── README.md                    # This file
├── admin/
│   ├── login.php               # Admin login
│   ├── dashboard.php           # Admin dashboard
│   ├── students.php            # Manage students
│   ├── classes.php             # Manage classes
│   ├── units.php               # Manage units and assignments
│   ├── trainers.php            # Manage trainers
│   ├── assign_units.php        # Assign units to classes
│   ├── view_attendance.php     # View attendance records
│   └── logout.php              # Admin logout
├── lecturer/
│   ├── login.php               # Lecturer login
│   ├── select_department.php   # Department selection
│   ├── dashboard.php           # Main attendance interface
│   ├── submit_attendance.php   # Process attendance submission
│   ├── view_attendance.php     # View attendance records
│   └── logout.php              # Lecturer logout
├── assets/
│   └── THIKATTILOGO.jpg        # Institute logo
└── student_*.php               # Student portal files
```

---

## Troubleshooting

### Database Connection Errors
1. Check your `.env` file has correct Supabase credentials
2. Verify your Supabase project is active
3. Ensure SSL is enabled: `SUPABASE_DB_SSL=true`
4. Check firewall settings allow outbound connections to Supabase

### Render Deployment Issues
1. **Build fails**: Check `composer.json` syntax
2. **502 Bad Gateway**: Verify start command is correct
3. **Database errors**: Confirm environment variables are set in Render dashboard
4. **Session issues**: Ensure disk is mounted for sessions in render.yaml

### Login Not Working
1. Clear browser cache and cookies
2. Verify database has seed data (run schema again if needed)
3. Check PHP session configuration
4. Ensure `config.php` is loading correctly

---

## Security Notes

⚠️ **Important for Production**:

1. **Change Default Passwords**: Update all default credentials immediately
2. **Enable HTTPS**: Render provides free SSL automatically
3. **Environment Variables**: Never commit `.env` to GitHub
4. **Session Security**: Set `SESSION_SECURE=true` in production with HTTPS
5. **Database Passwords**: Use strong, unique passwords
6. **Regular Backups**: Use Supabase's automatic backups or export regularly

### Recommended Enhancements
- Implement password hashing (bcrypt)
- Add CSRF protection to forms
- Implement rate limiting on login
- Add audit logging for admin actions
- Enable two-factor authentication for admins

---

## Support

For issues or questions:
1. Check the Troubleshooting section above
2. Review Supabase documentation: [supabase.com/docs](https://supabase.com/docs)
3. Review Render documentation: [render.com/docs](https://render.com/docs)

---

## Changelog

### Version 2.0.0 (Current)
- ✅ Migrated from MySQL to PostgreSQL (Supabase)
- ✅ Updated all database queries to use PDO
- ✅ Added Render deployment configuration
- ✅ Added environment variable support
- ✅ Improved security with prepared statements
- ✅ Added .gitignore for clean GitHub repo
- ✅ Updated README with deployment instructions

### Version 1.0.0 (Original)
- Initial MySQL-based implementation

---

## License

© 2025 Thika Technical Training Institute. All rights reserved.

This project is proprietary software developed for Thika Technical Training Institute.

---

## Credits

- **Database**: Supabase (PostgreSQL)
- **Hosting**: Render
- **PDF Generation**: DOMPDF
- **Frontend**: Tailwind CSS, Font Awesome

---

## Quick Deployment Checklist

- [ ] Create Supabase account
- [ ] Create Supabase project
- [ ] Run `supabase_schema.sql` in Supabase SQL Editor
- [ ] Copy `.env.example` to `.env`
- [ ] Fill in Supabase credentials in `.env`
- [ ] Test locally: `php -S localhost:8000`
- [ ] Create GitHub repository
- [ ] Push code to GitHub
- [ ] Create Render account
- [ ] Connect GitHub repo to Render
- [ ] Add environment variables to Render
- [ ] Deploy to Render
- [ ] Test all login systems (Admin, Lecturer, Student)
- [ ] Change default passwords

---

**Happy Deploying! 🚀**
