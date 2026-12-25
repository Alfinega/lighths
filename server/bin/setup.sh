#!/bin/bash
# One-time setup on the cPanel hosting. Run it yourself in cPanel > Terminal:
#   bash ~/lighths-site/server/bin/setup.sh            first installation
#   bash ~/lighths-site/server/bin/setup.sh login      new dashboard login or new password
#   bash ~/lighths-site/server/bin/setup.sh whatsapp   connect WhatsApp
#   bash ~/lighths-site/server/bin/setup.sh ssl        security certificate only
# Passwords are typed here, stay on this hosting account, and are never printed.
set -euo pipefail
umask 077
HERE="$(cd "$(dirname "$0")/.." && pwd)"
PRIVATE="$HOME/lighths-private"
CONFIG="$PRIVATE/config.php"
DOMAIN=alfinega.com
DB="$(whoami)_lighths"
DBUSER="$(whoami)_lhsapp" # cPanel refuses a user with the same name as the database
export LHS_CONFIG="$CONFIG"

# The plain "php" on this hosting is the web (CGI) build. Find a command-line build with PostgreSQL.
PHP=""
for P in /opt/alt/php85/usr/bin/php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php /usr/local/bin/php "$(command -v php || true)"; do
  if [ -x "$P" ] && [ "$("$P" -r 'echo PHP_SAPI, extension_loaded("pdo_pgsql") ? "+pg" : "";' 2>/dev/null)" = "cli+pg" ]; then PHP="$P"; break; fi
done
[ -n "$PHP" ] || { echo "No command-line PHP with PostgreSQL found. Nothing was changed."; exit 1; }

# Change values in config.php: pairs of path and value come in on standard input, NUL separated.
save() {
  "$PHP" -r '
    $f = getenv("LHS_CONFIG"); $c = is_file($f) ? require $f : [];
    $in = explode("\0", stream_get_contents(fopen("php://stdin", "r")));
    for ($i = 0; $i + 1 < count($in); $i += 2) { [$a, $b] = explode(".", $in[$i]); $c[$a][$b] = $in[$i + 1]; }
    file_put_contents($f, "<?php\nreturn " . var_export($c, true) . ";\n", LOCK_EX); chmod($f, 0600);'
}
# Read a password twice without showing it. Result in $SECRET.
ask_secret() {
  while true; do
    read -rsp "$1: " SECRET; echo
    read -rsp "Same again: " AGAIN; echo
    [ "$SECRET" = "$AGAIN" ] && [ "${#SECRET}" -ge 10 ] && return
    echo "They differ, or are shorter than 10 characters. Try again."
  done
}
api() {
  local out; out="$(uapi --output=json "$@")"
  printf '%s' "$out" | "$PHP" -r '$r = json_decode(stream_get_contents(fopen("php://stdin", "r")), true)["result"] ?? []; if (empty($r["status"])) { echo "  cPanel said: " . implode(" ", $r["errors"] ?? ["no answer"]) . "\n"; exit(1); }'
}
enc() { printf '%s' "$1" | "$PHP" -r 'echo rawurlencode(stream_get_contents(fopen("php://stdin", "r")));'; }

login() {
  read -rp "Dashboard email [lighths@$DOMAIN]: " EMAIL; EMAIL="${EMAIL:-lighths@$DOMAIN}"
  ask_secret "Dashboard password (10 characters or more)"
  printf '%s' "$SECRET" | "$PHP" "$HERE/bin/admin.php" user "$EMAIL"
}
whatsapp() {
  echo "From Meta > WhatsApp > API Setup. The templates to create are in server/README.md."
  read -rp "Phone number ID of the school's WhatsApp number: " PHONE_ID
  read -rsp "Permanent access token: " TOKEN; echo
  read -rp "School admin's own WhatsApp number (gets the alerts): " ADMIN
  printf '%s\0' whatsapp.phone_number_id "$PHONE_ID" whatsapp.token "$TOKEN" whatsapp.admin_number "$ADMIN" | save
  echo "Saved. Send one test application to check it."
}

# Free Let's Encrypt certificate for api.alfinega.com, renewed by a cron job. Uses acme.sh, pinned to one release.
ssl() {
  local acme="$HOME/.acme.sh/acme.sh" host="api.$DOMAIN" src
  read -rp "  Accept the Let's Encrypt terms (letsencrypt.org/repository) and get a certificate? [y/N] " YES
  case "$YES" in y|Y) ;; *) echo "  Skipped. The form cannot go live without it."; return 0 ;; esac
  if [ ! -x "$acme" ]; then
    src="$(mktemp -d "$PRIVATE/acme.XXXXXX")" # not /tmp: programs cannot run there
    git -c advice.detachedHead=false clone -q --depth 1 -b 3.1.8 https://github.com/acmesh-official/acme.sh "$src/acme"
    [ "$(git -C "$src/acme" rev-parse HEAD)" = b97f768379c96213161ff2f8d2ae8a67dbf0411b ] || { echo "  acme.sh is not the expected version. Stopped."; return 1; }
    (cd "$src/acme" && bash ./acme.sh --install --home "$HOME/.acme.sh" --no-profile >/dev/null)
    rm -rf "$src"
  fi
  # Exit code 2 means the certificate is still valid.
  "$acme" --issue --server letsencrypt -d "$host" -w "$HOME/$host" || [ $? -eq 2 ]
  "$acme" --deploy -d "$host" --deploy-hook cpanel_uapi
}

mkdir -p "$PRIVATE/sessions"
case "${1:-install}" in
  migrate) "$PHP" "$HERE/bin/admin.php" migrate ;;
  login) login ;;
  ssl) ssl ;;
  whatsapp) whatsapp ;;
  install)
    echo "1. Database"
    if [ -f "$CONFIG" ]; then echo "  Already set up."; else
      DBPASS="$("$PHP" -r 'echo bin2hex(random_bytes(24));')"
      api Postgresql create_user name="$DBUSER" password="$DBPASS"
      printf '%s\0' db.dsn "pgsql:host=/var/run/postgresql;dbname=$DB" db.user "$DBUSER" db.password "$DBPASS" | save
    fi
    api Postgresql grant_all_privileges user="$DBUSER" database="$DB"
    "$PHP" "$HERE/bin/admin.php" migrate
    echo "2. Mailboxes"
    for BOX in lighths dev.test; do
      if uapi --output=json Email list_pops | grep -q "\"$BOX@$DOMAIN\""; then echo "  $BOX@$DOMAIN exists already."; continue; fi
      ask_secret "Choose a password for $BOX@$DOMAIN"
      if api Email add_pop email="$BOX" domain="$DOMAIN" password="$(enc "$SECRET")" quota=1024; then echo "  $BOX@$DOMAIN created."
      else echo "  Not created. Run this command again with a stronger password."; fi
    done
    echo "3. Dashboard login"
    login
    echo "4. Security certificate"
    ssl
    echo "Done. Dashboard: https://lighths.dev.alfinega.com/admin" ;;
  *) echo "Use: setup.sh [login|whatsapp|ssl|migrate]"; exit 1 ;;
esac
