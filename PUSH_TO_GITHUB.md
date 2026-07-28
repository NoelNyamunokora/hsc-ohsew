# Push HSC-OHSEW System to GitHub

## Prerequisites

Ensure you have:
1. Git installed on your machine
2. GitHub SSH keys configured (or use HTTPS if preferred)
3. The repository already created at: https://github.com/NoelHSC/hsc-ohsew-system

## Step-by-Step Instructions

Run these commands in PowerShell or Command Prompt from the project root directory:

### 1. Initialize Git Repository

```powershell
git init
```

### 2. Create README (optional, if not exists)

```powershell
echo "# hsc-ohsew-system" | Out-File -Encoding UTF8 README.md
```

Or use:
```cmd
echo # hsc-ohsew-system > README.md
```

### 3. Add Files to Staging

```powershell
git add .
```

### 4. Create Initial Commit

```powershell
git commit -m "Initial commit: HSC OHSEW System with incident management, facility data, and DMO/PMD workflows"
```

### 5. Rename Branch to Main (if on master)

```powershell
git branch -M main
```

### 6. Add Remote Origin

**For SSH (recommended if keys are set up):**
```powershell
git remote add origin git@github.com:NoelHSC/hsc-ohsew-system.git
```

**For HTTPS (alternative):**
```powershell
git remote add origin https://github.com/NoelHSC/hsc-ohsew-system.git
```

### 7. Push to GitHub

```powershell
git push -u origin main
```

## Complete Script

Save as `push-to-github.ps1` and run:

```powershell
# Initialize
git init

# Create README
"# hsc-ohsew-system" | Out-File -Encoding UTF8 README.md

# Stage all files
git add .

# Initial commit
git commit -m "Initial commit: HSC OHSEW System with incident management, facility data, and DMO/PMD workflows"

# Rename to main
git branch -M main

# Add remote
git remote add origin git@github.com:NoelHSC/hsc-ohsew-system.git

# Push to GitHub
git push -u origin main
```

Run with:
```powershell
.\push-to-github.ps1
```

## Important Notes

1. **Before Pushing**, verify:
   - `.env` file is in `.gitignore` (don't commit secrets)
   - `vendor/` and `node_modules/` are in `.gitignore`
   - Large files aren't being committed

2. **If Repository Already Has Content**:
   - If the GitHub repo isn't empty, use `git pull origin main` first
   - Then resolve any conflicts

3. **SSH vs HTTPS**:
   - SSH requires keys to be configured (more secure, passwordless)
   - HTTPS requires GitHub personal access token (simpler setup)

4. **First Time Push Large Repo**:
   - May take a few minutes depending on internet speed
   - Monitor progress in console

## After Successful Push

✅ Your code is now on GitHub!

Next steps:
- Configure branch protection rules
- Set up CI/CD pipelines
- Add collaborators if needed
- Configure deployment workflows

## Troubleshooting

**Issue: "fatal: not a git repository"**
- Solution: Make sure you're in the project root directory

**Issue: "Permission denied (publickey)"**
- Solution: Check SSH keys are configured: `ssh -T git@github.com`

**Issue: "repository already exists"**
- Solution: Remove `.git` directory first: `rm -r .git` then start over

**Issue: Large files**
- Solution: Configure Git LFS for large files or remove them from history

## What's Being Committed

This initial commit includes:
- ✅ Laravel application code
- ✅ Database migrations and seeders
- ✅ Views and templates
- ✅ Models and controllers
- ✅ Services and middleware
- ✅ Configuration files (except .env)
- ✅ CSV data files
- ⚠️ May include: node_modules, vendor (if not in .gitignore)

Make sure `.gitignore` is properly configured before pushing!
