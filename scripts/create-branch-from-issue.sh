#!/usr/bin/env bash
# ==============================================================================
# Script: create-branch-from-issue.sh
# Purpose: Interactively select an open GitHub issue, create a standardized branch
#          (issue code + slug), push to origin, and auto-generate a linked Pull Request.
# Reference: SchoolPro Workflow Automation System
# ==============================================================================

set -euo pipefail

# Color palette for terminal output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
BOLD='\033[1m'
NC='\033[0m' # No Color

echo -e "${CYAN}${BOLD}======================================================================${NC}"
echo -e "${CYAN}${BOLD}   🚀 NMS - Create Git Branch & PR from Issue            ${NC}"
echo -e "${CYAN}${BOLD}======================================================================${NC}"

# 1. Check prerequisites
if ! command -v git >/dev/null 2>&1; then
  echo -e "${RED}❌ Error: Git is not installed on your system.${NC}"
  exit 1
fi

if ! command -v gh >/dev/null 2>&1; then
  echo -e "${RED}❌ Error: GitHub CLI ('gh') is not installed.${NC}"
  echo -e "${YELLOW}👉 Install with: brew install gh${NC}"
  exit 1
fi

if ! command -v node >/dev/null 2>&1; then
  echo -e "${RED}❌ Error: Node.js is not installed (required for JSON & slug parsing).${NC}"
  exit 1
fi

# Check GitHub CLI authentication
if ! gh auth status >/dev/null 2>&1; then
  echo -e "${YELLOW}⚠️  You are not authenticated with GitHub CLI.${NC}"
  echo -e "${CYAN}Launching GitHub CLI login flow...${NC}"
  gh auth login
fi

# 2. Check current git branch - MUST BE on 'main'
current_branch=$(git rev-parse --abbrev-ref HEAD 2>/dev/null || echo "")
if [ "$current_branch" != "main" ]; then
  echo -e "\n${RED}❌ Error: You must be on the 'main' branch to create a new branch!${NC}"
  echo -e "${YELLOW}👉 Current branch: ${BOLD}'${current_branch}'${NC}"
  echo -e "${CYAN}Please switch to 'main' and pull latest changes before branching:${NC}"
  echo -e "   ${BOLD}git checkout main && git pull origin main${NC}\n"
  exit 1
fi

# Ensure main branch is up to date with origin
echo -e "\n${BLUE}⏳ Pulling latest changes from origin/main...${NC}"
if ! git pull --ff-only origin main --quiet; then
  echo -e "${RED}❌ Error: Failed to fast-forward 'main' from 'origin/main'.${NC}"
  echo -e "${YELLOW}Please resolve sync issues on 'main' before creating a new branch.${NC}"
  exit 1
fi

# 3. Check git working directory status
if [ -n "$(git status --porcelain 2>/dev/null)" ]; then
  echo -e "\n${RED}❌ Error: Working directory has uncommitted changes on 'main'.${NC}"
  echo -e "${YELLOW}Please commit, stash, or clean your working tree before branching.${NC}"
  echo -e "   Run: ${BOLD}git status${NC} or ${BOLD}git stash${NC}\n"
  exit 1
fi

# 4. Fetch open issues from repository
echo -e "\n${BLUE}⏳ Fetching open GitHub issues...${NC}"
issues_json=$(gh issue list --state open --limit 30 --json number,title,labels 2>/dev/null || echo "[]")

issue_count=$(echo "$issues_json" | node -e '
  const data = JSON.parse(require("fs").readFileSync(0, "utf-8") || "[]");
  console.log(data.length);
' 2>/dev/null || echo "0")

if [ "$issue_count" -eq 0 ]; then
  echo -e "${YELLOW}ℹ️  No open issues found in this repository.${NC}"
  read -r -p "Enter issue number manually (or 'q' to cancel): " manual_issue
  if [[ "$manual_issue" =~ ^[Qq]$ || -z "$manual_issue" ]]; then
    exit 0
  fi
  selected_number="${manual_issue#\#}"
  selected_title=$(gh issue view "$selected_number" --json title -q .title 2>/dev/null || echo "issue-$selected_number")
else
  echo -e "${GREEN}Found ${BOLD}${issue_count}${NC}${GREEN} open issues:${NC}\n"

  # Display formatted list of issues
  node -e '
    const issues = JSON.parse(process.argv[1]);
    issues.forEach((item, index) => {
      const idx = String(index + 1).padStart(2, " ");
      const num = `#${item.number}`.padEnd(6, " ");
      const labels = (item.labels || []).map(l => l.name).join(", ");
      const labelBadge = labels ? ` \x1b[35m[${labels}]\x1b[0m` : "";
      console.log(` \x1b[36m[${idx}]\x1b[0m \x1b[33m${num}\x1b[0m \x1b[1m${item.title}\x1b[0m${labelBadge}`);
    });
  ' "$issues_json"

  echo ""
  while true; do
    read -r -p "👉 Enter index [1-${issue_count}] or issue number (#XX) (or 'q' to cancel): " user_choice

    if [[ "$user_choice" =~ ^[Qq]$ ]]; then
      echo -e "${YELLOW}Operation cancelled.${NC}"
      exit 0
    fi

    # Check if user entered an index (1..N)
    if [[ "$user_choice" =~ ^[0-9]+$ ]] && [ "$user_choice" -ge 1 ] && [ "$user_choice" -le "$issue_count" ]; then
      selected_number=$(node -e '
        const issues = JSON.parse(process.argv[1]);
        const idx = parseInt(process.argv[2], 10) - 1;
        console.log(issues[idx]?.number || "");
      ' "$issues_json" "$user_choice")

      selected_title=$(node -e '
        const issues = JSON.parse(process.argv[1]);
        const idx = parseInt(process.argv[2], 10) - 1;
        console.log(issues[idx]?.title || "");
      ' "$issues_json" "$user_choice")
      break
    fi

    # Check if user entered issue number directly (#42 or 42)
    clean_num="${user_choice#\#}"
    matched_title=$(node -e '
      const issues = JSON.parse(process.argv[1]);
      const num = parseInt(process.argv[2], 10);
      const found = issues.find(i => i.number === num);
      console.log(found ? found.title : "");
    ' "$issues_json" "$clean_num")

    if [ -n "$matched_title" ]; then
      selected_number="$clean_num"
      selected_title="$matched_title"
      break
    else
      echo -e "${RED}Invalid selection, please try again!${NC}"
    fi
  done
fi

echo -e "\n${CYAN}Selected issue: ${BOLD}#${selected_number} - ${selected_title}${NC}"

# 4. Generate clean URL/Git slug (with full accent normalization)
slug=$(node -e '
  const input = process.argv[1] || "";
  const slug = input
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/[đĐ]/g, "d")
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "")
    .slice(0, 50)
    .replace(/-+$/, "");
  console.log(slug);
' "$selected_title")

# Standard branch name: <issue_number>-<slug>
slug="${slug:-task}"
default_branch="${selected_number}-${slug}"

echo -e "\n${BLUE}Recommended branch name:${NC} ${GREEN}${BOLD}${default_branch}${NC}"
read -r -p "Press [Enter] to accept, or enter custom branch name: " custom_branch
branch_name="${custom_branch:-$default_branch}"

# Sanitize branch name
branch_name=$(echo "$branch_name" | tr ' ' '-' | sed -E 's/[^a-zA-Z0-9._\/-]+/-/g; s/--*/-/g; s/^-+//; s/-+$//')

# 5. Create and switch to local branch
echo -e "\n${BLUE}⏳ Creating and checking out branch '${BOLD}${branch_name}${NC}${BLUE}'...${NC}"

if git show-ref --verify --quiet "refs/heads/${branch_name}"; then
  echo -e "${YELLOW}Branch '${branch_name}' already exists locally. Switching to branch...${NC}"
  git checkout "${branch_name}"
else
  git checkout -b "${branch_name}"
fi

# 6. Initialize branch and push to remote origin
echo -e "\n${BLUE}⏳ Initializing commit and pushing branch to origin...${NC}"

# Create an initial empty commit to allow creating Pull Request immediately if branch has no commits
if ! git log -n 1 --pretty=format:"%s" 2>/dev/null | grep -q "issue-${selected_number}"; then
  git commit --allow-empty -m "chore(issue-${selected_number}): start work on #${selected_number} - ${selected_title}" --quiet
fi

git push -u origin "${branch_name}"

# 7. Auto-create Pull Request linked to the Issue
echo -e "\n${BLUE}⏳ Auto-generating Pull Request for Issue #${selected_number}...${NC}"

# Check if a PR already exists for this branch
existing_pr=$(gh pr list --head "${branch_name}" --json url --jq '.[0].url' 2>/dev/null || echo "")

if [ -n "$existing_pr" ]; then
  echo -e "${GREEN}✅ Pull Request already exists for this branch:${NC} ${BOLD}${existing_pr}${NC}"
else
  pr_title="[#${selected_number}] ${selected_title}"
  
  # Pull Request Template with Quality, Security & Architecture Guardrails
  pr_body=$(cat <<EOF
## 🎯 Linked Issue
Closes #${selected_number}

---

## 📝 Summary & Objectives
Work in progress for issue **#${selected_number}**: **${selected_title}**

- **Goal:** Implement and verify functionality required by the issue.
- **Scope:** Full-stack changes covering database, backend DDD/Clean Architecture, and Inertia + React (TypeScript / Mantine) frontend.

---

## 🏷️ Type of Change
- [ ] 🚀 **Feature** (non-breaking change which adds new functionality)
- [ ] 🐛 **Bug fix** (non-breaking change which resolves a defect)
- [ ] ♻️ **Refactor** (code quality / architectural improvement without behavior change)
- [ ] 🔒 **Security** (security hardening, permission checks, or vulnerability fix)
- [ ] ⚡ **Performance** (database query optimization, caching, or asset tuning)
- [ ] 🗄️ **Database Migration** (schema changes, indexes, or seeders)
- [ ] 📝 **Documentation** (API docs, code comments, or project guides)

---

## 🏛️ Architectural & Engineering Standards
- [ ] **Layered Architecture:** Follows Controller → UseCase → Service → Repository → Model/Observer conventions.
- [ ] **Identifiers & Routing:** Uses primary \`id\` and unique \`slug\` safely (including SoftDeletes considerations).
- [ ] **Audit & Optimistic Locking:** Maintains \`created_by\`, \`updated_by\`, \`created_at\`, \`updated_at\`, and \`version\` checks.
- [ ] **Soft Deletes:** Preserves logical deletion via \`deleted_at IS NULL\` checks.
- [ ] **Mass-Assignment Security:** Strict \`\$fillable\` whitelist configured (no unintended attribute leaks).
- [ ] **Input Validation:** Handled via dedicated Laravel \`FormRequest\` classes (never \`request()->all()\`).
- [ ] **Transactions:** Atomic \`DB::transaction(...)\` for state mutations.

---

## 🧪 Testing & Quality Assurance
- [ ] **Automated Tests:** Unit / Feature test cases added or updated in \`tests/\` (\`php artisan test --compact\`).
- [ ] **Code Formatting:** Laravel Pint executed without syntax or style errors (\`vendor/bin/pint --format agent\`).
- [ ] **Frontend Checks:** TypeScript & ESLint clean (\`npx tsc --noEmit\`, \`npm run lint\`) and production build passes (\`npm run build\`).
- [ ] **Security Audits:** Composer & NPM vulnerability scans executed (\`composer audit\`, \`npm audit\`).

---

## 🚀 Deployment & Operational Checklist
- [ ] Requires database migration (\`php artisan migrate\`)
- [ ] Requires new environment variables in \`.env.example\`
- [ ] Requires seeder execution (\`php artisan db:seed\`)
- [ ] Requires cache optimization (\`php artisan optimize\`)

---
*Pull Request automatically generated by NMS Project Workflow.*
EOF
)

  echo -e "${CYAN}Select Pull Request status:${NC}"
  echo "  1) Draft PR (Recommended while in progress)"
  echo "  2) Ready for Review"
  read -r -p "Select [1/2] (default: 1): " pr_type_choice

  extra_args=()
  if [[ "$pr_type_choice" != "2" ]]; then
    extra_args+=("--draft")
  fi

  pr_url=$(gh pr create \
    --base main \
    --title "$pr_title" \
    --body "$pr_body" \
    --head "$branch_name" \
    "${extra_args[@]}" 2>/dev/null || echo "")

  if [ -n "$pr_url" ]; then
    echo -e "\n${GREEN}${BOLD}🎉 Pull Request successfully created!${NC}"
    echo -e "${GREEN}👉 PR Link: ${BOLD}${pr_url}${NC}"
  else
    # Fallback if pr create needs manual intervention or web prompt
    echo -e "${YELLOW}Opening GitHub CLI Pull Request creation interface...${NC}"
    gh pr create --base main --title "$pr_title" --body "$pr_body" --head "$branch_name" "${extra_args[@]}" || true
  fi
fi

# 8. Success Summary
echo -e "\n${GREEN}${BOLD}======================================================================${NC}"
echo -e "${GREEN}${BOLD}   ✅ Branch & Pull Request Setup Complete!                          ${NC}"
echo -e "${GREEN}${BOLD}======================================================================${NC}"
echo -e "  📌 ${BOLD}Issue:${NC}       #${selected_number} - ${selected_title}"
echo -e "  🌿 ${BOLD}Branch:${NC}      ${branch_name}"
echo -e "  🔗 ${BOLD}Tracking:${NC}    origin/${branch_name}"
echo -e "  🚀 ${BOLD}Workflow:${NC}    You are ready to start coding!"
echo -e "${GREEN}${BOLD}======================================================================${NC}\n"
