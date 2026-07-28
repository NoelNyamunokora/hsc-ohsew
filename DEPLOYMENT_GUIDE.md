# HSC-OHSEW System - GitHub Deployment Guide

## 🚀 Quick Start

### Prerequisites
1. **Git** installed on your machine
   - Download from: https://git-scm.com/download/win
   - Add to PATH during installation

2. **GitHub SSH Keys** configured
   - Guide: https://docs.github.com/en/authentication/connecting-to-github-with-ssh
   - Test with: `ssh -T git@github.com`

3. **Repository Created**
   - https://github.com/NoelHSC/hsc-ohsew-system (should exist)

### Automated Push (Recommended)

**Using PowerShell Script:**
```powershell
.\GITHUB_PUSH_SETUP.ps1
```

**Or Manual Steps:**
```powershell
git init
echo "# hsc-ohsew-system" | Out-File -Encoding UTF8 README.md
git add .
git commit -m "Initial commit: HSC OHSEW System"
git branch -M main
git remote add origin git@github.com:NoelHSC/hsc-ohsew-system.git
git push -u origin main
```

---

## 📋 What's Being Committed

### ✅ Included Files
```
✓ Laravel Application Code
  - app/
  - routes/
  - config/
  - database/
  - resources/
  - bootstrap/

✓ Database
  - migrations/ (all schema changes)
  - seeders/ (initial data)

✓ Documentation
  - This guide
  - FACILITY_IMPORT_SUMMARY.md
  - CHANGES_SUMMARY.md

✓ CSV Data Files
  - public/zimbabwe_districts_provinces.csv
  - public/health_facility_list_geocodes.csv
```

### ❌ Excluded Files (.gitignore)
```
✗ .env (secrets)
✗ vendor/ (dependencies)
✗ node_modules/ (dependencies)
✗ /storage/ (uploads)
✗ /public/build/ (build files)
✗ /public/hot/ (dev only)
```

---

## 🔒 Security Checklist

Before pushing, verify:

- [ ] `.env` file is NOT being committed
  ```powershell
  git status | grep -i env
  ```

- [ ] `.env.example` exists with placeholder values
  ```powershell
  cat .env.example
  ```

- [ ] `vendor/` and `node_modules/` are in `.gitignore`

- [ ] No API keys or secrets in config files

- [ ] `.git/config` doesn't expose private information
  ```powershell
  git config --list
  ```

---

## 📊 System Overview

### Current Implementation Status

#### ✅ Completed Features
1. **Role-Based Registration**
   - PMD (Provincial Medical Director) - province level
   - DMO (District Medical Officer) - district level
   - National-level roles
   - Facility-level roles

2. **Incident Management Workflow**
   - Supervisor → DMO → PMD → Medical Board
   - Escalation logic with province/district matching
   - Multi-stage workflow tracking

3. **Database Structure**
   - 62 provinces/districts
   - 1,162 health facilities with coordinates
   - Incident tracking with workflow checkpoints
   - Role-based permission system

4. **Data Import**
   - Districts and provinces from CSV
   - Health facilities with GPS coordinates
   - 92.9% import success rate

#### 🔄 In Progress/Recent Changes
- PMD incident detail page (pmd-review.blade.php) - Fixed rendering
- WorkflowValidationService - Enhanced error handling
- Facility import optimization

#### 📝 Key Files Modified Recently
```
database/seeders/ImportDistrictsAndFacilitiesSeeder.php
app/Services/WorkflowValidationService.php
resources/views/incidents/pmd-review.blade.php
database/migrations/2026_07_29_000001_add_missing_districts.php
database/migrations/2026_07_29_000002_add_more_missing_districts.php
```

---

## 🔧 Setup After Clone

When cloning this repository on another machine:

```bash
# Clone repository
git clone git@github.com:NoelHSC/hsc-ohsew-system.git
cd hsc-ohsew-system

# Install PHP dependencies
composer install

# Install Node dependencies (if used)
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Build assets
npm run build

# Start development server
php artisan serve
```

---

## 📚 Documentation Files

- **FACILITY_IMPORT_SUMMARY.md** - Facility data import details
- **PUSH_TO_GITHUB.md** - Detailed push instructions
- **GITHUB_PUSH_SETUP.ps1** - Automated setup script
- **DEPLOYMENT_GUIDE.md** - This file
- **CHANGES_SUMMARY.md** - All system changes made

---

## 🐛 Known Issues & Skipped Facilities

### Remaining Issues (89 facilities skipped)
1. CSV has "Masonaland Central" typo (35 facilities)
2. Bulawayo listed as Manicaland district (35 facilities)
3. Invalid data in source CSV (2 facilities)
4. Missing facility types (17 facilities)

**Solution**: Re-export CSV with corrections and re-run import seeder.

---

## 🚢 Deployment Steps

### Development Environment
```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder

# Start server
php artisan serve
```

### Production Environment
```bash
# Install production dependencies
composer install --optimize-autoloader --no-dev
npm run build

# Setup
php artisan key:generate
php artisan config:cache
php artisan route:cache

# Database
php artisan migrate --force
php artisan db:seed --class=RolesAndPermissionsSeeder

# Start queue if using async jobs
php artisan queue:work
```

---

## 📞 Support

For issues or questions:
1. Check existing GitHub issues
2. Review FACILITY_IMPORT_SUMMARY.md for data issues
3. Check CHANGES_SUMMARY.md for recent modifications

---

## 📅 Version Info

- **Laravel**: 12
- **PHP**: 8.2+
- **Database**: MySQL 8.0+
- **Last Updated**: July 29, 2026

---

## ✨ Key Features

- 🔐 Role-based access control with permissions
- 📍 Geographic facility mapping with coordinates
- 🔄 Multi-stage incident workflow
- 👥 User management by role/location
- 📊 Dashboard analytics
- 🏥 Health facility database with 1,162 facilities
- 📋 Comprehensive audit logging

---

**Ready to push? Run:**
```powershell
.\GITHUB_PUSH_SETUP.ps1
```

**Or visit:** https://github.com/NoelHSC/hsc-ohsew-system
