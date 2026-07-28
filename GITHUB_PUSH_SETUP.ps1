# GitHub Push Setup Script for HSC-OHSEW System
# This script initializes git and pushes to GitHub

# Check if git is available
$gitPath = Get-Command git -ErrorAction SilentlyContinue
if (-not $gitPath) {
    Write-Host "⚠️  Git is not installed or not in PATH" -ForegroundColor Yellow
    Write-Host "Please install Git from: https://git-scm.com/download/win" -ForegroundColor Cyan
    exit 1
}

Write-Host "✓ Git found: $(git --version)" -ForegroundColor Green
Write-Host ""

# Check if already a git repository
if (Test-Path .\.git) {
    Write-Host "⚠️  This directory is already a git repository" -ForegroundColor Yellow
    Write-Host "Skipping git init..." -ForegroundColor Cyan
} else {
    Write-Host "📦 Initializing git repository..." -ForegroundColor Cyan
    git init
    Write-Host "✓ Git repository initialized" -ForegroundColor Green
}

Write-Host ""

# Create README if it doesn't exist
if (-not (Test-Path README.md)) {
    Write-Host "📝 Creating README.md..." -ForegroundColor Cyan
    "# hsc-ohsew-system`n`nHealth Service Commission OHSEW System" | Out-File -Encoding UTF8 README.md
    Write-Host "✓ README.md created" -ForegroundColor Green
} else {
    Write-Host "✓ README.md already exists" -ForegroundColor Green
}

Write-Host ""

# Check git status
Write-Host "📋 Git status:" -ForegroundColor Cyan
git status --short | Select-Object -First 20
Write-Host ""

# Stage files
Write-Host "📤 Staging files..." -ForegroundColor Cyan
git add .
Write-Host "✓ Files staged" -ForegroundColor Green
Write-Host ""

# Check if there are changes to commit
$status = git status --porcelain
if ($status) {
    Write-Host "💾 Creating initial commit..." -ForegroundColor Cyan
    git commit -m "Initial commit: HSC OHSEW System - Incident management, facility database, and DMO/PMD workflows with role-based access control"
    Write-Host "✓ Commit created" -ForegroundColor Green
} else {
    Write-Host "⚠️  No changes to commit" -ForegroundColor Yellow
}

Write-Host ""

# Rename branch to main
$currentBranch = git rev-parse --abbrev-ref HEAD
if ($currentBranch -ne "main") {
    Write-Host "🔄 Renaming branch from '$currentBranch' to 'main'..." -ForegroundColor Cyan
    git branch -M main
    Write-Host "✓ Branch renamed to main" -ForegroundColor Green
} else {
    Write-Host "✓ Already on main branch" -ForegroundColor Green
}

Write-Host ""

# Check if remote already exists
$remoteExists = git remote get-url origin 2>$null
if ($remoteExists) {
    Write-Host "✓ Remote 'origin' already configured: $remoteExists" -ForegroundColor Green
} else {
    Write-Host "🔗 Adding remote origin..." -ForegroundColor Cyan
    git remote add origin git@github.com:NoelHSC/hsc-ohsew-system.git
    Write-Host "✓ Remote added: git@github.com:NoelHSC/hsc-ohsew-system.git" -ForegroundColor Green
}

Write-Host ""

# Verify connection before pushing
Write-Host "🔐 Testing SSH connection to GitHub..." -ForegroundColor Cyan
$sshTest = ssh -T git@github.com 2>&1 | Out-String
if ($sshTest -like "*successfully*" -or $sshTest -like "*authenticated*") {
    Write-Host "✓ SSH connection successful" -ForegroundColor Green
} else {
    Write-Host "⚠️  SSH connection test output:" -ForegroundColor Yellow
    Write-Host $sshTest -ForegroundColor Yellow
    Write-Host ""
    Write-Host "If you see 'Permission denied', set up SSH keys:" -ForegroundColor Cyan
    Write-Host "1. https://docs.github.com/en/authentication/connecting-to-github-with-ssh" -ForegroundColor Cyan
}

Write-Host ""

# Push to GitHub
Write-Host "🚀 Pushing to GitHub..." -ForegroundColor Cyan
Write-Host "Branch: main" -ForegroundColor Cyan
Write-Host "Remote: origin (git@github.com:NoelHSC/hsc-ohsew-system.git)" -ForegroundColor Cyan
Write-Host ""

git push -u origin main

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "✅ SUCCESS! Code pushed to GitHub" -ForegroundColor Green
    Write-Host ""
    Write-Host "Repository URL: https://github.com/NoelHSC/hsc-ohsew-system" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Next steps:" -ForegroundColor Cyan
    Write-Host "1. Configure branch protection rules" -ForegroundColor Cyan
    Write-Host "2. Set up CI/CD pipelines" -ForegroundColor Cyan
    Write-Host "3. Add collaborators if needed" -ForegroundColor Cyan
    Write-Host "4. Create documentation" -ForegroundColor Cyan
} else {
    Write-Host ""
    Write-Host "❌ Push failed" -ForegroundColor Red
    Write-Host "Check the error message above and resolve any issues" -ForegroundColor Red
}
