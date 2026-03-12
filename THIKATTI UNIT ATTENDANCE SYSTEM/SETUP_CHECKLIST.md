# 🎯 SETUP VERIFICATION CHECKLIST

## ✅ Pre-Configuration Status

Your project comes **pre-configured** with the following Supabase credentials:

| Component | Status | Details |
|-----------|--------|---------|
| **Supabase Project** | ✅ Ready | thikatti-attendance |
| **Database Host** | ✅ Configured | db.wyojkctoncnjqapphuvy.supabase.co |
| **Database Port** | ✅ Configured | 5432 |
| **Database Name** | ✅ Configured | postgres |
| **Database User** | ✅ Configured | postgres |
| **.env File** | ✅ Created | Already has all credentials |

---

## 🚀 QUICK START (3 Steps)

### Step 1: Run Database Schema in Supabase ⏱️ 2 minutes

1. Go to: https://supabase.com/dashboard/project/wyojkctoncnjqapphuvy
2. Click **SQL Editor** (left sidebar)
3. Click **New Query**
4. Open `supabase_schema.sql` file
5. Copy ALL content
6. Paste into SQL Editor
7. Click **Run** (or press Ctrl+Enter)
8. ✅ Verify success message

### Step 2: Verify Tables ⏱️ 1 minute

1. Click **Table Editor** (left sidebar)
2. Confirm you see these 8 tables:
   - ✅ admins
   - ✅ attendance
   - ✅ class_units
   - ✅ classes
   - ✅ departments
   - ✅ students
   - ✅ trainers
   - ✅ units

### Step 3: Test Locally ⏱️ 3 minutes

```bash
# Open terminal in project folder
cd "c:\Users\user\Desktop\THIKATTI UNIT ATTENDANCE SYSTEM"

# Install dependencies (first time only)
composer install

# Start local server
php -S localhost:8000
```

Then open: http://localhost:8000/test_connection.php

**Expected Result**: All green checkmarks ✅

---

## 🔐 TEST ALL LOGINS

After running schema, test these logins:

### Admin Login ✅
```
URL: http://localhost:8000/admin/login.php
Username: admin
Password: admin123
```

### Lecturer Login ✅
```
URL: http://localhost:8000/lecturer/login.php
Username: john
Password: john123
```

### Student Login ✅
```
URL: http://localhost:8000/student_login.php
Admission: E001
Password: 123456
```

---

## 📊 DEPLOYMENT TO RENDER

### Prerequisites
- [x] Supabase database configured (schema run)
- [x] Local testing successful
- [ ] GitHub account
- [ ] Render account (free at render.com)

### Deploy Steps

#### 1. Push to GitHub
```bash
git init
git add .
git commit -m "Thikatti Attendance System - Ready for deployment"
git remote add origin https://github.com/YOUR_USERNAME/thikatti-attendance.git
git push -u origin main
```

⚠️ **IMPORTANT**: The `.env` file is in `.gitignore` and won't be uploaded!

#### 2. Deploy on Render

1. Go to https://render.com
2. Sign up/Login (use GitHub for easiest setup)
3. Click **New +** → **Web Service**
4. Connect your GitHub repository
5. Configure:

| Setting | Value |
|---------|-------|
| Name | thikatti-attendance |
| Region | Oregon (free tier) |
| Branch | main |
| Root Directory | (leave blank) |
| Runtime | PHP |
| Build Command | `composer install --no-dev --optimize-autoloader` |
| Start Command | `php -S 0.0.0.0:$PORT -t ./` |
| Instance Type | Starter (Free) |

6. Click **Advanced**
7. Add these environment variables:

```
DATABASE_URL = postgresql://postgres:njr02qrSY0C21RGC@db.wyojkctoncnjqapphuvy.supabase.co:5432/postgres
SUPABASE_DB_SSL = true
APP_ENV = production
SESSION_SECURE = false
```

8. Click **Create Web Service**
9. Wait 3-5 minutes for deployment ✅

---

## ✅ VERIFICATION CHECKLIST

### Local Testing
- [ ] Schema successfully run in Supabase
- [ ] All 8 tables visible in Table Editor
- [ ] `test_connection.php` shows all green
- [ ] Admin login works
- [ ] Lecturer login works
- [ ] Student login works

### Before Deploying
- [ ] All local tests pass
- [ ] Code pushed to GitHub
- [ ] `.env` file NOT committed (check `.gitignore`)
- [ ] Render account created

### After Deploying
- [ ] Render deployment successful (no errors in logs)
- [ ] Live site accessible
- [ ] Admin login works on live site
- [ ] Lecturer login works on live site
- [ ] Student login works on live site

---

## 🆘 TROUBLESHOOTING

### "Connection refused" or database error

**Solution**: 
1. Verify schema was run in Supabase SQL Editor
2. Check DATABASE_URL in `.env` matches your credentials
3. Ensure no extra spaces in password

### Tables don't exist

**Solution**:
1. Go to Supabase Dashboard
2. SQL Editor → New Query
3. Run `supabase_schema.sql` again

### Can't login after schema run

**Solution**:
1. Check Table Editor → trainers table
2. Verify john and mary exist
3. If not, re-run the INSERT statements from schema

### Render build fails

**Solution**:
1. Check Render logs for specific error
2. Verify `composer.json` is valid
3. Ensure Build Command is exact: `composer install --no-dev --optimize-autoloader`

### 502 Bad Gateway on Render

**Solution**:
1. Wait 2-3 minutes (Render is spinning up)
2. Check logs in Render dashboard
3. Verify Start Command: `php -S 0.0.0.0:$PORT -t ./`

---

## 📞 SUPPORT

### Your Supabase Dashboard
https://supabase.com/dashboard/project/wyojkctoncnjqapphuvy

### Your Render Dashboard (after deployment)
https://dashboard.render.com

### Test Connection Page (local)
http://localhost:8000/test_connection.php

---

## 🎉 YOU'RE READY!

Once all checkboxes are ticked, your system is:
- ✅ Running on Supabase PostgreSQL
- ✅ Ready for Render deployment
- ✅ Fully functional with all login systems

**Next Steps**:
1. Change default passwords in Supabase Table Editor
2. Add real student data via Admin dashboard
3. Train staff on system usage
4. Monitor usage via Render logs

---

**Happy Deploying! 🚀**

© 2025 Thika Technical Training Institute
