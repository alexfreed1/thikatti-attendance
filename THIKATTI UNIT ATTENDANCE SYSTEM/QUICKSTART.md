# 🚀 QUICK START GUIDE - 5 Minute Setup

## For Local Testing

### 1️⃣ Create Supabase Database (3 min)
```
1. Go to supabase.com → Sign Up
2. New Project → Name: "thikatti"
3. Set password (SAVE IT!)
4. Wait for project to create
5. Go to SQL Editor
6. Copy contents of supabase_schema.sql
7. Paste and Run
```

### 2️⃣ Configure Environment (1 min)
```bash
# Copy example file
cp .env.example .env

# Edit .env with your Supabase credentials:
DATABASE_URL=postgresql://postgres:[PASSWORD]@db.[REF].supabase.co:5432/postgres
SUPABASE_DB_SSL=true
```

### 3️⃣ Install & Run (1 min)
```bash
composer install
php -S localhost:8000
```

### 4️⃣ Test Connection
```
Open: http://localhost:8000/test_connection.php
All green? ✅ You're ready!
```

---

## 🎯 Quick Test

### Test All Logins:
```
ADMIN:
→ http://localhost:8000/admin/login.php
→ admin / admin123

LECTURER:
→ http://localhost:8000/lecturer/login.php
→ john / john123

STUDENT:
→ http://localhost:8000/student_login.php
→ E001 / 123456
```

---

## 🌐 Deploy to Render (5 min)

### 1. Push to GitHub
```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/you/repo.git
git push -u origin main
```

### 2. Deploy on Render
```
1. Go to render.com → Sign Up
2. New + → Web Service
3. Connect your GitHub repo
4. Settings:
   - Build: composer install --no-dev
   - Start: php -S 0.0.0.0:$PORT -t ./
5. Add Environment Variables:
   - DATABASE_URL = (your Supabase URL)
   - SUPABASE_DB_SSL = true
   - APP_ENV = production
6. Create Web Service
```

### 3. Done! ✅
Your site is live at: `https://your-app.onrender.com`

---

## 📋 Default Credentials

| Role | Username | Password | URL |
|------|----------|----------|-----|
| Admin | admin | admin123 | /admin/login.php |
| Trainer | john | john123 | /lecturer/login.php |
| Trainer | mary | mary123 | /lecturer/login.php |
| Student | E001 | 123456 | /student_login.php |

---

## ⚠️ Important Notes

1. **NEVER commit .env file** (it's in .gitignore)
2. **Change default passwords** after first login
3. **Test locally first** before deploying
4. **Use test_connection.php** to diagnose issues

---

## 🆘 Troubleshooting

**Can't connect to database?**
- Check DATABASE_URL format
- Ensure password has no spaces
- URL-encode special characters

**Tables missing?**
- Re-run supabase_schema.sql in Supabase

**Render build fails?**
- Check composer.json syntax
- View build logs in Render dashboard

---

## 📞 Need Help?

1. Run: `http://localhost:8000/test_connection.php`
2. Check DEPLOYMENT_GUIDE.md for detailed steps
3. Review README.md for full documentation

---

**That's it! You're ready to go! 🎉**
