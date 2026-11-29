# Suggested meaningful Git history

Commit stages as you actually implement and test them. Do not backdate or fabricate commits.

```bash
git init
git add README.md ASSUMPTIONS.md ARCHITECTURE.md AI_LOG.md TEST_PLAN.md .env.example .gitignore
git commit -m "docs: define loyalty program scope and assumptions"

git add database config
git commit -m "feat: add customer, code and rewards schema"

git add index.php register.php login.php customer
git commit -m "feat: build customer account and points dashboard"

git add admin/codes.php admin/index.php
git commit -m "feat: generate one-time product box codes"

git add customer/claim.php
git commit -m "feat: verify product codes and award points"

git add customer/rewards.php admin/rewards.php admin/redemptions.php
git commit -m "feat: add reward catalogue and redemption workflow"

git add admin/login.php admin/logout.php assets uploads
git commit -m "feat: add factory owner interface and shared styling"

git add TEST_PLAN.md AI_LOG.md
git commit -m "test: document fraud and redemption scenarios"
```
