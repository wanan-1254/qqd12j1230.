FROM php:7.4-fpm

# 安装 Nginx、SQLite 依赖和 PHP 扩展
RUN apt-get update && apt-get install -y \
    nginx \
    libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite sqlite3 \
    && docker-php-ext-enable pdo_sqlite sqlite3 \
    && rm -rf /var/lib/apt/lists/*

# 配置 PHP
RUN { \
    echo "upload_max_filesize = 20M"; \
    echo "post_max_size = 20M"; \
    echo "memory_limit = 256M"; \
    echo "date.timezone = Asia/Shanghai"; \
    echo "session.save_handler = files"; \
    echo "session.save_path = /tmp/sessions"; \
    echo "error_reporting = E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED"; \
    echo "display_errors = Off"; \
    echo "log_errors = On"; \
    } > /usr/local/etc/php/conf.d/custom.ini

# 创建 session 目录
RUN mkdir -p /tmp/sessions && chmod 777 /tmp/sessions

# 复制 Nginx 配置
COPY nginx.conf /etc/nginx/nginx.conf

# 复制项目文件
COPY . /var/www/html/

# 设置权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# 创建启动脚本
RUN echo '#!/bin/bash\n\
mkdir -p /tmp/sessions && chmod 777 /tmp/sessions\n\
php-fpm -D\n\
nginx -g "daemon off;"' > /start.sh && chmod +x /start.sh

EXPOSE 8080

CMD ["/start.sh"]