<?php
// 优先从 Railway 环境变量读取数据库配置，本地开发用默认值
$dbconfig = array(
    'host'   => getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: 'localhost',
    'port'   => intval(getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306),
    'user'   => getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'mydg',
    'pwd'    => getenv('MYSQLPASSWORD') ?: getenv('DB_PWD') ?: 'mydg',
    'dbname' => getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'mydg'
);