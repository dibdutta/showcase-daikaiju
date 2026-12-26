# Pinned: 8.3.36 fixes PHP2Shell (CVE-2026-109618, CVE-2026-109619)
FROM php:8.3.36-apache

# Install GD dependencies (for image processing)
RUN apt-get update && apt-get install -y libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

# Install mysqli extension
RUN docker-php-ext-install mysqli

# Enable mysqli
RUN docker-php-ext-enable mysqli

# Enable mod_rewrite for SEO-friendly URLs
RUN a2enmod rewrite

# Suppress Apache ServerName warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Allow .htaccess overrides in document root
RUN echo '<Directory /var/www/html>\n    AllowOverride All\n</Directory>' > /etc/apache2/conf-available/allowoverride.conf \
    && a2enconf allowoverride

# Web pages can never show PHP error text to visitors: php_admin_flag cannot be overridden by
# ini_set() or .htaccess. Command-line PHP (cron) is unaffected.
RUN printf 'php_admin_flag display_errors Off\nphp_admin_flag display_startup_errors Off\n' \
    > /etc/apache2/conf-available/php-no-display.conf \
    && a2enconf php-no-display

# Configure PHP for production
RUN { \
    echo 'session.save_path = "/var/www/html/sessions"'; \
    echo 'upload_max_filesize = 20M'; \
    echo 'post_max_size = 25M'; \
    echo 'memory_limit = 256M'; \
    echo 'max_execution_time = 120'; \
    echo 'session.upload_progress.enabled = 0'; \
    echo 'log_errors = On'; \
    echo 'display_errors = Off'; \
    echo 'display_startup_errors = Off'; \
    echo 'error_log = /dev/stderr'; \
    echo 'error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING'; \
    } > /usr/local/etc/php/conf.d/custom.ini

# Copy application source
COPY src/ /var/www/html/

# Clear and recreate Smarty compile dirs so no stale compiled templates are served
RUN rm -rf /var/www/html/templates_c/* /var/www/html/admin_templates_c/* \
    && mkdir -p /var/www/html/sessions \
    /var/www/html/templates_c \
    /var/www/html/admin_templates_c \
    /var/www/html/poster_photo \
    /var/www/html/bulkupload \
    && chown -R www-data:www-data /var/www/html/sessions \
    /var/www/html/templates_c \
    /var/www/html/admin_templates_c \
    /var/www/html/poster_photo \
    /var/www/html/bulkupload

EXPOSE 80

# Entrypoint clears Smarty compile caches (EFS-mounted) on every container start
COPY docker-entrypoint.sh /docker-entrypoint.sh
RUN chmod +x /docker-entrypoint.sh
ENTRYPOINT ["/docker-entrypoint.sh"]
