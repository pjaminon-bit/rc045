FROM php:8.3-apache

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends curl rsync util-linux libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev python3-fonttools python3-brotli; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" gd exif; \
    php -r 'foreach (["gd", "curl", "mbstring"] as $ext) { if (!extension_loaded($ext)) { fwrite(STDERR, "Missing extension: $ext\n"); exit(1); } }'; \
    a2enmod rewrite headers deflate filter; \
    rm -rf /var/lib/apt/lists/*

COPY . /opt/rc045/source/
RUN set -eux; \
    php /opt/rc045/source/scripts/coolify/optimize-images.php /opt/rc045/source; \
    php /opt/rc045/source/scripts/coolify/optimize-critical-assets.php /opt/rc045/source; \
    /usr/bin/python3 /opt/rc045/source/scripts/coolify/subset-public-font.py /opt/rc045/source; \
    install -m 0755 /opt/rc045/source/scripts/coolify/start.sh /usr/local/bin/rc045-start; \
    install -D -m 0644 /opt/rc045/source/scripts/coolify/runtime-excludes.txt /usr/local/share/rc045/runtime-excludes.txt; \
    install -m 0644 /opt/rc045/source/scripts/coolify/apache.conf /etc/apache2/conf-available/rc045.conf; \
    install -m 0644 /opt/rc045/source/scripts/coolify/php.ini /usr/local/etc/php/conf.d/rc045.ini; \
    install -m 0644 /opt/rc045/source/scripts/coolify/migrate-tariffs.php /usr/local/share/rc045/migrate-tariffs.php; \
    a2enconf rc045; \
    rm -rf /opt/rc045/source/scripts /opt/rc045/source/Dockerfile /opt/rc045/source/.dockerignore; \
    apache2ctl configtest

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=10s --start-period=30s --retries=3 CMD test "$(curl -sS -o /dev/null -w '%{http_code}' -H 'X-Forwarded-Proto: https' http://127.0.0.1/)" = 200
ENTRYPOINT ["/usr/local/bin/rc045-start"]
CMD ["apache2-foreground"]
