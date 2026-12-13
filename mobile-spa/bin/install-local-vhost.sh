#!/usr/bin/env bash
set -euo pipefail

VHOST_FILE="/opt/lampp/etc/extra/httpd-vhosts.conf"
VHOST_SOURCE="/opt/lampp/htdocs/sgk-vizite/.ssl/mobile.vizit-e.site-vhost.conf"
HOSTS_FILE="/etc/hosts"
DOMAIN="mobile.vizit-e.site"
MARKER="# >>> mobile.vizit-e.site (Vizit-e Mobile SPA) >>>"
END_MARKER="# <<< mobile.vizit-e.site (Vizit-e Mobile SPA) <<<"

if [[ $EUID -ne 0 ]]; then
    echo "HATA: Bu betik root yetkisi gerektirir. 'sudo bash $0' seklinde calistirin." >&2
    exit 1
fi

if [[ ! -f "$VHOST_SOURCE" ]]; then
    echo "Vhost şablonu bulunamadı: $VHOST_SOURCE" >&2
    exit 1
fi

if grep -qF "$MARKER" "$VHOST_FILE"; then
    cp -a "$VHOST_FILE" "${VHOST_FILE}.bak.$(date +%Y%m%d%H%M%S)"
    tmp=$(mktemp)
    awk -v m="$MARKER" -v e="$END_MARKER" '
        $0 == m { skip = 1 }
        !skip   { print }
        $0 == e { skip = 0 }
    ' "$VHOST_FILE" > "$tmp"
    mv "$tmp" "$VHOST_FILE"
fi

{
    printf '\n%s\n' "$MARKER"
    cat "$VHOST_SOURCE"
    printf '%s\n' "$END_MARKER"
} >> "$VHOST_FILE"
echo "Apache vhost eklendi: $DOMAIN"

if ! grep -qE "(^|[[:space:]])${DOMAIN//./\.}([[:space:]]|$)" "$HOSTS_FILE"; then
    cp -a "$HOSTS_FILE" "${HOSTS_FILE}.bak.$(date +%Y%m%d%H%M%S)"
    printf '127.0.0.1    %s\n' "$DOMAIN" >> "$HOSTS_FILE"
    echo "/etc/hosts kaydı eklendi: $DOMAIN"
else
    echo "/etc/hosts kaydı zaten mevcut: $DOMAIN"
fi

/opt/lampp/bin/httpd -t
/opt/lampp/lampp reloadapache || /opt/lampp/lampp restartapache

echo "Hazır: https://$DOMAIN"
