# Setup Git Repository

To push the changes to the GitHub repository, follow these steps:

## 1. Install Git (if not already installed)
- Download from https://git-scm.com/download/win
- Install with default options

## 2. Configure Git
```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

## 3. Navigate to project directory
```bash
cd D:\hsc-ohsew-system
```

## 4. Initialize Git (if not already initialized)
```bash
git init
```

## 5. Add remote origin
```bash
git remote add origin https://github.com/NoelHSC/hsc-ohsew-system.git
```

## 6. Add all changes
```bash
git add .
```

## 7. Create commit
```bash
git commit -m "feat: PMD dashboard with real data, incidents test seeder, and chart integration

- Added PMD incidents listing pages with live search and filtering
- Implemented real-time charts for incidents by facility type and status distribution
- Created test data seeder with 10 Zimbabwean incident records
- Fixed database column error for pmd_review_completed_at
- Updated provincial dashboard with Chart.js integration
- All charts now display real data from database queries"
```

## 8. Push to GitHub
```bash
git push -u origin main
```

If you get an authentication error, you may need to:
- Use personal access token instead of password
- Or configure SSH keys for GitHub
