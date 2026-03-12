# DEPLOYMENT GUIDE - Thika Technical Training Institute Attendance System

## 📋 Quick Deployment Checklist

### Prerequisites
- [ ] Supabase account (free at supabase.com)
- [ ] GitHub account
- [ ] Render account (free at render.com)
- [ ] PHP 8.0+ installed locally (for testing)
- [ ] Composer installed locally

---

## ✅ YOUR SUPABASE IS ALREADY CONFIGURED!

Your Supabase project is already set up with these details:

| Setting | Value |
|---------|-------|
| **Project Name** | thikatti-attendance |
| **Project URL** | https://wyojkctoncnjqapphuvy.supabase.co |
| **Host** | db.wyojkctoncnjqapphuvy.supabase.co |
| **Port** | 5432 |
| **Database** | postgres |
| **User** | postgres |

⚠️ **IMPORTANT**: Your `.env` file is already configured with these credentials. **NEVER commit this file to GitHub!**

---

## 🚀 STEP-BY-STEP DEPLOYMENT

### Step 1: Verify Supabase Database (2 minutes)

1. **Login to Supabase Dashboard**
   - Go to https://wyojkctoncnjqapphuvy.supabase.co
   - Sign in with your credentials

2. **Run Database Schema**
   - In Supabase dashboard, click **"SQL Editor"** (left sidebar)
   - Click **"New Query"**
   - Open the file `supabase_schema.sql` from this project
   - Copy ALL contents
   - Paste into Supabase SQL Editor
   - Click **"Run"** or press `Ctrl+Enter`
   - You should see "Success. No rows returned"

3. **Verify Tables Created**
   - Click **"Table Editor"** (left sidebar)
   - You should see 8 tables:
     - admins
     - attendance
     - class_units
     - classes
     - departments
     - students
     - trainers
     - units

---

### Step 2: Test Locally (5 minutes)

1. **Open Project Folder**
   ```bash
   cd "c:\Users\user\Desktop\THIKATTI UNIT ATTENDANCE SYSTEM"
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Test Connection** (Your .env is already configured!)
   ```bash
   php -S localhost:8000
   ```
   - Open browser: `http://localhost:8000/test_connection.php`
   - All tests should pass ✅

4. **Test Login Systems**
   - Admin: `http://localhost:8000/admin/login.php`
     - Username: `admin`
     - Password: `admin123`
   - Lecturer: `http://localhost:8000/lecturer/login.php`
     - Username: `john`
     - Password: `john123`
   - Student: `http://localhost:8000/student_login.php`
     - Admission: `E001`
     - Password: `123456`

---

### Step 3: Push to GitHub (3 minutes)

1. **Initialize Git** (if not already done)
   ```bash
   git init
   git add .
   git commit -m "Initial commit - Thikatti Attendance System"
   ```

2. **Create GitHub Repository**
   - Go to https://github.com/new
   - Repository name: `thikatti-attendance`
   - Make it **Public** or **Private** (your choice)
   - Click "Create repository"

3. **Push Code**
   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/thikatti-attendance.git
   git branch -M main
   git push -u origin main
   ```

⚠️ **IMPORTANT**: Make sure `.env` file is NOT committed (it's in `.gitignore`)

---

### Step 4: Deploy to Render (10 minutes)

1. **Create Render Account**
   - Go to https://render.com
   - Click "Sign Up"
   - Use GitHub login (easiest)

2. **Create New Web Service**
   - Click **"New +"** → **"Web Service"**
   - Click **"Connect a repository"**
   - Find and select `thikatti-attendance`
   - Click **"Connect"**

3. **Configure Service**
   Fill in these settings:

   | Setting | Value |
   |---------|-------|
   | **Name** | `thikatti-attendance` |
   | **Region** | Oregon (closest to free tier) |
   | **Branch** | `main` |
   | **Root Directory** | Leave blank |
   | **Runtime** | `PHP` |
   | **Build Command** | `composer install --no-dev --optimize-autoloader` |
   | **Start Command** | `php -S 0.0.0.0:$PORT -t ./` |
   | **Instance Type** | **Starter (Free)** |

4. **Add Environment Variables**
   Click **"Advanced"** then **"Add Environment Variable"**:

   ```
   Key: DATABASE_URL
   Value: postgresql://postgres:njr02qrSY0C21RGC@db.wyojkctoncnjqapphuvy.supabase.co:5432/postgres
   ```

   ```
   Key: SUPABASE_DB_SSL
   Value: true
   ```

   ```
   Key: APP_ENV
   Value: production
   ```

   ```
   Key: SESSION_SECURE
   Value: false
   ```

   ⚠️ **Note**: These values are already in your `.env` file for local testing.

5. **Deploy**
   - Click **"Create Web Service"**
   - Wait 3-5 minutes for deployment
   - You'll see "Your service is live"

6. **Test Live Site**
   - Click the URL (e.g., `https://thikatti-attendance.onrender.com`)
   - Test all login systems

---

## 🔧 STEP 5: Post-Deployment Tasks

### Change Default Passwords (CRITICAL!)

1. **Admin Password**
   - Login as admin
   - Go to database via Supabase Table Editor
   - Edit `admins` table
   - Change password from `admin123`

2. **Trainer Passwords**
   - Edit `trainers` table in Supabase
   - Change passwords for john and mary

### Add Real Data

1. **Add Departments** (if needed)
   - Login as admin
   - Go to Manage Departments

2. **Add Classes**
   - Manage Classes → Add new classes

3. **Add Students**
   - Option 1: Add manually via Admin dashboard
   - Option 2: Import via CSV

4. **Add Trainers**
   - Manage Trainers → Add new trainers
   - Assign to departments

---

## 📝 TROUBLESHOOTING

### Database Connection Failed

**Symptoms**: Error on all pages, can't login

**Solution**:
1. Check DATABASE_URL format:
   ```
   postgresql://postgres:YOUR_PASSWORD@db.XXXXX.supabase.co:5432/postgres
   ```
2. Ensure no spaces in password
3. Special characters in password? URL-encode them:
   - `@` → `%40`
   - `#` → `%23`
   - `$` → `%24`

### Tables Missing

**Symptoms**: "Table doesn't exist" error

**Solution**:
1. Go to Supabase SQL Editor
2. Re-run `supabase_schema.sql`
3. Check Table Editor to confirm tables exist

### Render Build Fails

**Symptoms**: "Build failed" in Render dashboard

**Solution**:
1. Check `composer.json` syntax
2. View build logs in Render dashboard
3. Ensure PHP version is 8.0+

### 502 Bad Gateway

**Symptoms**: Site shows 502 error

**Solution**:
1. Wait 2-3 minutes (Render spinning up)
2. Check Render logs for errors
3. Verify start command is correct

### Sessions Not Working

**Symptoms**: Can't stay logged in

**Solution**:
1. In Render dashboard, ensure disk is mounted
2. Check `render.yaml` has sessions disk configured
3. Set SESSION_SECURE=false for HTTP

---

## 🎯 DEFAULT CREDENTIALS

### Admin
```
URL: /admin/login.php
Username: admin
Password: admin123
```

### Lecturers
```
URL: /lecturer/login.php

Trainer 1:
Username: john
Password: john123
Department: Electrical

Trainer 2:
Username: mary
Password: mary123
Department: Mechanical
```

### Students
```
URL: /student_login.php

Students must be added by admin first, then can self-register.

Demo students:
- E001 (Alice Mwangi)
- E002 (Brian Otieno)
- E003 (Catherine Njoroge)
- M001 (Daniel Kimani)

Password: 123456 (for admin-created students)
```

---

## 📊 MONITORING & MAINTENANCE

### Check Render Logs
1. Go to Render dashboard
2. Click your service
3. Click "Logs" tab
4. View real-time logs

### Check Supabase Usage
1. Go to Supabase dashboard
2. Click "Settings" → "Billing"
3. Monitor database size and API calls

### Backup Database
1. Supabase auto-backs up daily (on paid plans)
2. Manual backup:
   - Go to SQL Editor
   - Run: `SELECT * FROM table_name;`
   - Export as CSV

### Update Code
```bash
# Make changes locally
git add .
git commit -m "Description of changes"
git push origin main
```
Render auto-deploys on push to main branch!

---

## 🔒 SECURITY BEST PRACTICES

1. ✅ **Change default passwords immediately**
2. ✅ **Use strong database password**
3. ✅ **Never commit .env file**
4. ✅ **Enable HTTPS** (Render does this automatically)
5. ✅ **Regular backups** of database
6. ✅ **Monitor logs** for suspicious activity
7. ✅ **Update dependencies** regularly

---

## 📞 SUPPORT RESOURCES

### Supabase
- Docs: https://supabase.com/docs
- Discord: https://discord.supabase.com

### Render
- Docs: https://render.com/docs
- Support: support@render.com

### PHP
- Docs: https://www.php.net/docs.php

### This Project
- Check README.md for detailed features
- Run test_connection.php for diagnostics

---

## ✅ DEPLOYMENT COMPLETE!

Your Thika Technical Training Institute Attendance System is now:
- ✅ Running on Supabase (PostgreSQL)
- ✅ Deployed on Render
- ✅ Accessible worldwide
- ✅ Ready for production use

**Next Steps**:
1. Change all default passwords
2. Add real student/trainer data
3. Train staff on system usage
4. Monitor usage and performance

---

**Happy Deploying! 🚀**

© 2025 Thika Technical Training Institute
