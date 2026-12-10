#!/bin/sh
set -eu

root=/var/www/html
source=/opt/rc045/source
marker="$root/.rc045-runtime"

# Never start on the disposable container layer. Never adopt an unrelated
# non-empty volume: rsync deliberately removes retired application code.
if ! mountpoint -q "$root"; then
    echo "RC045: configureer eerst een dedicated persistent volume op $root" >&2
    exit 1
fi
if [ ! -f "$marker" ]; then
    if [ -n "$(find "$root" -mindepth 1 -maxdepth 1 -print -quit)" ]; then
        echo "RC045: volume is niet leeg en heeft geen RC045-marker; start geweigerd" >&2
        exit 1
    fi
    printf '%s\n' 'rc045-runtime-v1' > "$marker"
fi
if [ -L "$marker" ] || [ "$(cat "$marker")" != rc045-runtime-v1 ]; then
    echo "RC045: ongeldige volumemarker" >&2
    exit 1
fi
chown root:root "$marker"
chmod 0600 "$marker"

# Private runtime files must not be symlinks. The public data/upload
# directories are separate writable paths, not destinations for Git code.
for p in data data-backups images images/fotoboek images/sponsors .rc045-sessions \
    beheer-config.php beheer-users.json beheer-log.json beheer-login-pogingen.json \
    aanmelden-pogingen.php vertaal-config.php leden-data.php vergaderingen-data.php \
    taken-data.php operationele-taken-data.php evenementen-data.php; do
    if [ -L "$root/$p" ]; then
        echo "RC045: onverwachte symlink in runtimepad $p" >&2
        exit 1
    fi
done

# Coolify must use consistent container naming (no rolling updates).
# Only repository-managed paths are synchronized; runtime files are excluded.
rsync -a --delete --chown=root:root --chmod=D755,F644 \
    --exclude-from=/usr/local/share/rc045/runtime-excludes.txt \
    "$source/" "$root/"

# Atomic root-level JSON/PHP writes need directory write access. Sticky bit
# prevents the web user from removing or replacing root-owned source files.
chown root:www-data "$root"
chmod 1775 "$root"

for dir in data images/fotoboek images/sponsors; do
    install -d -o www-data -g www-data -m 0755 "$root/$dir"
    chown -R --no-dereference www-data:www-data "$root/$dir"
done
for dir in data-backups .rc045-sessions; do
    install -d -o www-data -g www-data -m 0700 "$root/$dir"
    chown -R --no-dereference www-data:www-data "$root/$dir"
done
for file in beheer-config.php beheer-users.json beheer-log.json beheer-login-pogingen.json \
    aanmelden-pogingen.php vertaal-config.php leden-data.php vergaderingen-data.php \
    taken-data.php operationele-taken-data.php evenementen-data.php; do
    if [ -e "$root/$file" ]; then
        if [ ! -f "$root/$file" ]; then
            echo "RC045: verwacht een normaal bestand op $file" >&2
            exit 1
        fi
        chown www-data:www-data "$root/$file"
        chmod 0600 "$root/$file"
    fi
done

runuser -u www-data -- php /usr/local/share/rc045/migrate-tariffs.php

exec docker-php-entrypoint "$@"
