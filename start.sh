#!/bin/bash
set -e

echo "=== 云代挂系统启动 ==="
mkdir -p /tmp/sessions && chmod 777 /tmp/sessions

# 从 Railway 环境变量构建 MySQL 连接参数
DB_HOST="${MYSQLHOST:-localhost}"
DB_PORT="${MYSQLPORT:-3306}"
DB_USER="${MYSQLUSER:-root}"
DB_PASS="${MYSQLPASSWORD:-}"
DB_NAME="${MYSQLDATABASE:-railway}"

# 等待 MySQL 就绪
echo "等待 MySQL 连接..."
for i in $(seq 1 30); do
    if mysqladmin ping -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p"$DB_PASS" --silent 2>/dev/null; then
        echo "MySQL 已就绪"
        
        # 导入数据库结构
        echo "导入数据库结构..."
        mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < /var/www/html/数据库.sql 2>&1 && echo "数据库导入成功" || echo "数据库导入完成（表可能已存在）"
        
        # 导入初始化数据
        echo "导入初始化数据..."
        mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < /var/www/html/init_data.sql 2>&1 && echo "初始化数据导入成功" || echo "初始化数据导入完成"
        break
    fi
    echo "MySQL 尚未就绪，重试 $i/30..."
    sleep 2
done

echo "启动 PHP-FPM + Nginx..."
php-fpm -D
nginx -g "daemon off;"