#!/bin/sh
set -e
cd "$(dirname "$0")/.."
SITE_ROOT="$(pwd)"
PROD_PATH=/var/www/gnkmed_ru_usr/data/www/gnkmed.ru
# Bare repo OUTSIDE docroot — never keep .git under www/
DEPLOY_GIT=/var/www/gnkmed_ru_usr/data/deploy/gnkmed.git
HOST=gnkmed-new
PROD_USER=gnkmed_ru_usr
REMOTE=origin
BRANCH=main

echo "==> Push local commits (if any)"
git status -sb | head -5
git push "$REMOTE" "$BRANCH"

echo "==> Deploy on production via git (repo outside docroot)"
ssh "$HOST" "set -e
  PROD_PATH='$PROD_PATH'
  DEPLOY_GIT='$DEPLOY_GIT'
  BRANCH='$BRANCH'
  REMOTE='$REMOTE'
  PROD_USER='$PROD_USER'

  # Repo is owned by PROD_USER (chown below); root's git needs it trusted explicitly
  export GIT_CONFIG_COUNT=1 GIT_CONFIG_KEY_0=safe.directory GIT_CONFIG_VALUE_0=\"\$DEPLOY_GIT\"

  mkdir -p \"\$(dirname \"\$DEPLOY_GIT\")\"

  if [ ! -d \"\$DEPLOY_GIT\" ]; then
    echo 'cloning bare repo outside docroot...'
    GIT_TERMINAL_PROMPT=0 git clone --bare https://github.com/bziksv/gnkmed.git \"\$DEPLOY_GIT\"
  fi

  # Never leave .git in the web root (disk + security)
  if [ -e \"\$PROD_PATH/.git\" ]; then
    echo 'removing .git from docroot...'
    rm -rf \"\$PROD_PATH/.git\"
  fi

  if [ -f \"\$PROD_PATH/bitrix/license_key.php\" ]; then
    cp -a \"\$PROD_PATH/bitrix/license_key.php\" /tmp/gnkmed_license_key.php.bak
  fi

  cd \"\$DEPLOY_GIT\"
  # Update local main ref (FETCH_HEAD alone is unreliable on bare repos)
  GIT_TERMINAL_PROMPT=0 git fetch \"\$REMOTE\" \"+\${BRANCH}:\${BRANCH}\"
  # Update tracked files only; leave secrets/upload/untracked alone
  GIT_TERMINAL_PROMPT=0 git --work-tree=\"\$PROD_PATH\" checkout -f \"\$BRANCH\" -- .
  git gc --prune=now --quiet 2>/dev/null || true

  if [ ! -f \"\$PROD_PATH/bitrix/license_key.php\" ] && [ -f /tmp/gnkmed_license_key.php.bak ]; then
    cp -a /tmp/gnkmed_license_key.php.bak \"\$PROD_PATH/bitrix/license_key.php\"
    echo 'restored bitrix/license_key.php'
  fi

  chown -R \"\${PROD_USER}:\${PROD_USER}\" \"\$PROD_PATH\" \"\$DEPLOY_GIT\"
  rm -rf \"\$PROD_PATH/bitrix/cache/\"* \"\$PROD_PATH/bitrix/managed_cache/\"* \"\$PROD_PATH/bitrix/stack_cache/\"* 2>/dev/null || true
  git --git-dir=\"\$DEPLOY_GIT\" log -1 --oneline \"\$BRANCH\"
  echo cache_cleared
"

echo "==> Verify"
# Site IP on s2 (DNS may still point at the previous server)
VERIFY_IP=153.76.173.96
/usr/bin/curl -sS -o /dev/null -w 'home %{http_code}\n' --max-time 20 --resolve "gnkmed.ru:443:${VERIFY_IP}" "https://gnkmed.ru/"
/usr/bin/curl -sS -o /dev/null -w 'git_head %{http_code}\n' --max-time 10 -L --max-redirs 3 --resolve "gnkmed.ru:443:${VERIFY_IP}" "https://gnkmed.ru/.git/HEAD" || true
echo "==> Done"
