#!/bin/sh
# Builds dist/plg_system_ghostchat.zip, the file Joomla installs.
# It stops if the version differs between ghostchat.xml, the plugin class,
# updates.xml and the CHANGELOG, or if a file Joomla checks has CRLF endings.
set -eu

cd "$(dirname "$0")"

version=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' ghostchat.xml | head -1)
class_version=$(sed -n "s/.*const VERSION = '\(.*\)';.*/\1/p" src/Extension/GhostChat.php)
update_version=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' updates.xml | head -1)
changelog_version=$(sed -n 's/^## \([0-9][^ ]*\) - .*/\1/p' CHANGELOG.md | head -1)

for v in "$class_version" "$update_version" "$changelog_version"; do
  if [ "$v" != "$version" ]; then
    echo "Version mismatch: ghostchat.xml $version, class $class_version, updates.xml $update_version, CHANGELOG $changelog_version" >&2
    exit 1
  fi
done

files="ghostchat.xml LICENSE.txt services src language"

if grep -rlI "$(printf '\r')" $files >/dev/null 2>&1; then
  echo "CRLF line endings found:" >&2
  grep -rlI "$(printf '\r')" $files >&2
  exit 1
fi

mkdir -p dist
zip_name="plg_system_ghostchat.zip"
rm -f "dist/$zip_name"
# -X leaves out extra file attributes; -D leaves out directory entries.
zip -q -r -X -D "dist/$zip_name" $files -x '*.DS_Store'
echo "dist/$zip_name"
