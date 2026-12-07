#!/usr/bin/env bash
set -euo pipefail

VERSION="${1:-1.0.0}"
THEME_SLUG="aksara-global"
DIST_DIR="dist"
STAGE_DIR="${DIST_DIR}/${THEME_SLUG}"
ZIP_FILE="${DIST_DIR}/${THEME_SLUG}-v${VERSION}.zip"

rm -rf "${STAGE_DIR}" "${ZIP_FILE}"
mkdir -p "${STAGE_DIR}"

rsync -av \
  --exclude='.git*' \
  --exclude='dist' \
  --exclude='scripts' \
  --exclude='.editorconfig' \
  --exclude='node_modules' \
  ./ "${STAGE_DIR}/"

(cd "${DIST_DIR}" && zip -r "${THEME_SLUG}-v${VERSION}.zip" "${THEME_SLUG}")
rm -rf "${STAGE_DIR}"

echo "✅ Rilis WordPress Theme siap diinstal: ${ZIP_FILE}"
