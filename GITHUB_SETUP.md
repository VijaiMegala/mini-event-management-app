# GitHub Repository Setup Guide

This guide will help you set up your Event Management monorepo on GitHub following industrial standards.

## 🚀 Initial Repository Setup

### 1. Create GitHub Repository

1. Go to [GitHub](https://github.com) and create a new repository
2. Repository name: `event-management-monorepo`
3. Description: `Full-stack event management system with Laravel API and Next.js frontend`
4. Visibility: Public or Private (your choice)
5. **Do NOT** initialize with README, .gitignore, or license (we already have these)

### 2. Initialize Git Repository

```bash
# Initialize git repository
git init

# Add all files
git add .

# Create initial commit
git commit -m "feat: initial monorepo setup with Laravel backend and Next.js frontend"

# Add remote origin (replace with your repository URL)
git remote add origin https://github.com/your-username/event-management-monorepo.git

# Push to main branch
git branch -M main
git push -u origin main
```

## 🔧 Repository Configuration

### 1. Branch Protection Rules

Go to **Settings > Branches** and add rules for `main` branch:

- ✅ Require a pull request before merging
- ✅ Require status checks to pass before merging
- ✅ Require branches to be up to date before merging
- ✅ Require linear history
- ✅ Include administrators

### 2. Required Status Checks

Configure these required status checks:
- `Backend Tests`
- `Frontend Tests`
- `Security Scan`

### 3. Repository Settings

**General Settings:**
- ✅ Allow auto-merge
- ✅ Automatically delete head branches
- ✅ Allow squash merging
- ✅ Allow merge commits
- ✅ Allow rebase merging

**Security Settings:**
- ✅ Enable vulnerability alerts
- ✅ Enable Dependabot alerts
- ✅ Enable Dependabot security updates

## 📋 Issue Templates

### 1. Bug Report Template

Create `.github/ISSUE_TEMPLATE/bug_report.md`:

```markdown
---
name: Bug report
about: Create a report to help us improve
title: '[BUG] '
labels: bug
assignees: ''
---

**Describe the bug**
A clear and concise description of what the bug is.

**To Reproduce**
Steps to reproduce the behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected behavior**
A clear and concise description of what you expected to happen.

**Screenshots**
If applicable, add screenshots to help explain your problem.

**Environment:**
- OS: [e.g. iOS]
- Browser [e.g. chrome, safari]
- Version [e.g. 22]

**Additional context**
Add any other context about the problem here.
```

### 2. Feature Request Template

Create `.github/ISSUE_TEMPLATE/feature_request.md`:

```markdown
---
name: Feature request
about: Suggest an idea for this project
title: '[FEATURE] '
labels: enhancement
assignees: ''
---

**Is your feature request related to a problem? Please describe.**
A clear and concise description of what the problem is.

**Describe the solution you'd like**
A clear and concise description of what you want to happen.

**Describe alternatives you've considered**
A clear and concise description of any alternative solutions or features you've considered.

**Additional context**
Add any other context or screenshots about the feature request here.
```

## 🔄 Pull Request Template

Create `.github/pull_request_template.md`:

```markdown
## Description
Brief description of changes made.

## Type of Change
- [ ] Bug fix (non-breaking change which fixes an issue)
- [ ] New feature (non-breaking change which adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to not work as expected)
- [ ] Documentation update
- [ ] Refactoring (no functional changes)

## Testing
- [ ] Backend tests pass
- [ ] Frontend tests pass
- [ ] Manual testing completed
- [ ] New tests added for new functionality

## Checklist
- [ ] My code follows the project's style guidelines
- [ ] I have performed a self-review of my own code
- [ ] I have commented my code, particularly in hard-to-understand areas
- [ ] I have made corresponding changes to the documentation
- [ ] My changes generate no new warnings
- [ ] I have added tests that prove my fix is effective or that my feature works
- [ ] New and existing unit tests pass locally with my changes

## Screenshots (if applicable)
Add screenshots to help explain your changes.

## Additional Notes
Any additional information that reviewers should know.
```

## 🔐 Secrets Configuration

Go to **Settings > Secrets and variables > Actions** and add:

### Required Secrets

- `SLACK_WEBHOOK` - For deployment notifications (optional)
- `DOCKER_USERNAME` - Docker Hub username (if using Docker Hub)
- `DOCKER_PASSWORD` - Docker Hub password (if using Docker Hub)

### Environment Variables

Create environments:
- `staging` - For staging deployments
- `production` - For production deployments

## 📊 Repository Insights

### 1. Enable Insights

- Go to **Insights** tab
- Enable all available insights
- Set up dependency graph
- Configure security alerts

### 2. Code Owners

Create `.github/CODEOWNERS`:

```
# Global owners
* @your-username

# Backend specific
apps/backend/ @backend-team

# Frontend specific
apps/frontend/ @frontend-team

# CI/CD
.github/workflows/ @devops-team
```

## 🏷️ Labels Setup

Create these labels for better issue/PR management:

**Type Labels:**
- `bug` - Something isn't working
- `enhancement` - New feature or request
- `documentation` - Improvements or additions to documentation
- `refactor` - Code change that neither fixes a bug nor adds a feature

**Priority Labels:**
- `priority: high` - High priority
- `priority: medium` - Medium priority
- `priority: low` - Low priority

**Component Labels:**
- `backend` - Backend related
- `frontend` - Frontend related
- `database` - Database related
- `docker` - Docker related
- `ci/cd` - CI/CD related

**Status Labels:**
- `in progress` - Currently being worked on
- `needs review` - Ready for review
- `blocked` - Blocked by something
- `duplicate` - This issue or pull request already exists

## 🚀 Deployment Setup

### 1. GitHub Pages (Optional)

If you want to host documentation:

1. Go to **Settings > Pages**
2. Source: Deploy from a branch
3. Branch: `gh-pages`
4. Folder: `/ (root)`

### 2. Environments

Create environments for:
- `staging` - Staging deployments
- `production` - Production deployments

Each environment can have:
- Protection rules
- Required reviewers
- Environment secrets
- Deployment branches

## 📈 Monitoring Setup

### 1. GitHub Actions Insights

Monitor your CI/CD pipeline performance:
- Go to **Actions** tab
- Check workflow runs
- Monitor job durations
- Review failure rates

### 2. Dependabot

Enable Dependabot for:
- Security updates
- Version updates
- Pull request creation

## ✅ Final Checklist

- [ ] Repository created and initialized
- [ ] Branch protection rules configured
- [ ] Issue and PR templates created
- [ ] Secrets configured
- [ ] Environments set up
- [ ] Labels configured
- [ ] CODEOWNERS file created
- [ ] CI/CD pipeline working
- [ ] Documentation updated
- [ ] Team access configured

## 🎉 You're Ready!

Your monorepo is now set up following industrial standards. You can:

1. Start developing with `npm run dev`
2. Create feature branches for new work
3. Use pull requests for code review
4. Deploy automatically with GitHub Actions
5. Monitor your application with built-in insights

Happy coding! 🚀
