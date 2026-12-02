#!/usr/bin/env bash
set -euo pipefail
umask 077

DOMAIN_ROOT="/home/u464987102/domains/mohnispanails.com"
LEGACY="$DOMAIN_ROOT/mohnispanails"
MODERN="$DOMAIN_ROOT/mohnispanails-modern"
WEB_ROOT="$DOMAIN_ROOT/public_html"
PHP=/opt/alt/php83/usr/bin/php
BASE=https://mohnispanails.com
STAGING=${1:?Pass the path to the staged deployment files}
ARCHIVE="$MODERN/public/old"
AUTH_FILE="$DOMAIN_ROOT/.mohni-old-password"

if [[ ! -L "$WEB_ROOT" || $(readlink -f "$WEB_ROOT") != "$LEGACY/public" || -e "$ARCHIVE" || -L "$ARCHIVE" || -e "$AUTH_FILE" ]]; then
    echo 'Unexpected document root or existing archive. Stopping before making changes.' >&2
    exit 1
fi

BACKUP=$(mktemp -d "$DOMAIN_ROOT/modern-cutover-XXXXXXXX")
cp -p "$MODERN/.env" "$BACKUP/modern.env"
cp -p "$MODERN/public/.htaccess" "$BACKUP/modern.htaccess"
SWITCHED=0
ENV_CHANGED=0

point_document_root() {
    local link="$BACKUP/document-root-next"
    ln -s "$1" "$link"
    mv -Tf "$link" "$WEB_ROOT"
}

rollback_on_failure() {
    local status=$?
    if [[ "$status" == 0 ]]; then
        return
    fi
    if [[ "$SWITCHED" == 1 ]]; then
        point_document_root "$LEGACY/public"
    fi
    if [[ -L "$BACKUP/old-preview-symlink" && ! -e "$LEGACY/public/modern" && ! -L "$LEGACY/public/modern" ]]; then
        mv -T "$BACKUP/old-preview-symlink" "$LEGACY/public/modern"
    fi
    cp -p "$BACKUP/modern.htaccess" "$MODERN/public/.htaccess"
    if [[ "$ENV_CHANGED" == 1 ]]; then
        cp -p "$BACKUP/modern.env" "$MODERN/.env"
        (cd "$MODERN" && "$PHP" artisan config:cache)
    fi
    if [[ -d "$ARCHIVE" ]]; then
        mv "$ARCHIVE" "$BACKUP/failed-archive"
    fi
    if [[ -f "$AUTH_FILE" ]]; then
        mv "$AUTH_FILE" "$BACKUP/failed-archive-password"
    fi
    echo "Cutover failed. Live document root restored. Backup: $BACKUP" >&2
    exit "$status"
}
trap rollback_on_failure EXIT

cd "$MODERN"
"$PHP" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $hash = (string) config("modern-preview.password_hash");
    if (password_get_info($hash)["algoName"] !== "bcrypt") {
        fwrite(STDERR, "Expected the existing preview bcrypt password hash.\n");
        exit(1);
    }
    echo "mohni:", $hash, PHP_EOL;
' > "$AUTH_FILE"
cp "$AUTH_FILE" "$BACKUP/archive-permanent.htpasswd"
SMOKE_PASSWORD=$(openssl rand -hex 24)
MOHNI_SMOKE_PASSWORD="$SMOKE_PASSWORD" "$PHP" -r '
    echo "cutover-test:", password_hash(getenv("MOHNI_SMOKE_PASSWORD"), PASSWORD_BCRYPT), PHP_EOL;
' >> "$AUTH_FILE"

install -m 755 -d "$BACKUP/archive-stage"
install -m 644 "$STAGING/legacy-public-index.php" "$BACKUP/archive-stage/index.php"
cat > "$BACKUP/archive-stage/.htaccess" <<'ARCHIVE_RULES'
DirectoryIndex index.php
Options -Indexes -MultiViews
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    RewriteRule ^index[.]php$ - [L]
    RewriteRule ^ index.php [L]
</IfModule>
ARCHIVE_RULES
chmod 644 "$BACKUP/archive-stage/.htaccess"
mv "$BACKUP/archive-stage" "$ARCHIVE"
install -m 644 "$STAGING/.htaccess" "$MODERN/public/.htaccess"

status_at() {
    curl --max-time 25 --silent --show-error --output /dev/null --write-out '%{http_code}' "$@"
}

expect_status() {
    local expected="$1"
    local url="$2"
    shift 2
    local actual
    actual=$(status_at "$@" "$url")
    if [[ "$expected" != "$actual" ]]; then
        echo "Expected HTTP $expected, received $actual at $url" >&2
        return 1
    fi
}

verify_archive() {
    local prefix="$1"
    expect_status 401 "$BASE$prefix/old/?check=$CHECK"
    expect_status 401 "$BASE$prefix/old/services/laser-hair-removal?check=$CHECK"
    expect_status 401 "$BASE$prefix/old/css/app.css?check=$CHECK"
    curl --max-time 25 --fail --silent --show-error --user "cutover-test:$SMOKE_PASSWORD" \
        "$BASE$prefix/old/?check=$CHECK" --output "$BACKUP/old-home.html"
    grep -qi '<html' "$BACKUP/old-home.html"
    grep -q '/old/css/' "$BACKUP/old-home.html"
    expect_status 200 "$BASE$prefix/old/services/laser-hair-removal?check=$CHECK" --user "cutover-test:$SMOKE_PASSWORD"
    expect_status 200 "$BASE$prefix/old/css/app.css?check=$CHECK" --user "cutover-test:$SMOKE_PASSWORD"
}

CHECK=$(openssl rand -hex 8)
verify_archive '/modern'

ENV_CHANGED=1
"$PHP" "$STAGING/configure_modern_preview.php" "$MODERN/.env" live
chmod 600 "$MODERN/.env"
"$PHP" artisan config:cache
"$PHP" artisan view:cache
point_document_root "$MODERN/public"
SWITCHED=1
if [[ -L "$LEGACY/public/modern" && $(readlink -f "$LEGACY/public/modern") == "$MODERN/public" ]]; then
    mv -T "$LEGACY/public/modern" "$BACKUP/old-preview-symlink"
fi

curl --max-time 25 --fail --silent --show-error "$BASE/?check=$CHECK" --output "$BACKUP/live-home.html"
grep -q 'Feel at home' "$BACKUP/live-home.html"
expect_status 200 "$BASE/services/laser-hair-removal?check=$CHECK"
expect_status 200 "$BASE/css/interior-palette.css?check=$CHECK"
verify_archive ''

mv -f "$BACKUP/archive-permanent.htpasswd" "$AUTH_FILE"
trap - EXIT
echo "Modern site is live, /old is password protected, and rollback files are in $BACKUP"

if ! curl --max-time 20 --max-redirs 3 --location --fail --silent --show-error \
    "$BASE/modern/?check=$CHECK" --output "$BACKUP/modern-redirect.html" \
    || ! grep -q 'Feel at home' "$BACKUP/modern-redirect.html"; then
    echo 'The former /modern URL needs a separate redirect check.' >&2
fi
