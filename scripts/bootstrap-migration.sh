#!/usr/bin/env bash
set -euo pipefail
target="${1:-trisoline-v4-work}"
if [[ -e "$target" ]]; then
  echo "Target already exists; choose a new directory." >&2
  exit 1
fi
git clone --single-branch --branch develop https://github.com/ayatamine/trisoline_main_chat.git "$target"
cd "$target"
git remote rename origin legacy
git remote add origin https://github.com/ayatamine/trisoline_v4.git
git switch -c migration/filament-v4
# Keep original history locally; do not push until security review.
git ls-files | grep -Ei '(^|/)(\.env($|\.)|.*\.sql(\.gz)?$|.*(credential|service.account|private.key).*)' || true
printf '%s\n' 'Review tracked secrets and historical commits before pushing. Do not use production credentials.' 'Install locked dependencies with composer install --no-scripts, then follow MIGRATION.md from the new repository.' 'No database changes or deployment performed.'
