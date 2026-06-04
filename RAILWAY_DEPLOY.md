# Railway 部署指南（SQLite 版 - 零配置）

## 特点
- 不需要 MySQL 数据库
- 不需要任何外部依赖
- 数据库自动初始化
- Railway 免费额度即可运行

## 部署步骤

### 1. 创建 GitHub 私有仓库

1. 打开 https://github.com/new
2. 创建私有仓库（不要公开，这是商业源码）
3. 把本项目的所有文件 push 上去

```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/你的用户名/仓库名.git
git push -u origin main
```

### 2. 在 Railway 上部署

1. 打开 https://railway.app
2. 点击 **"New Project"** → **"Deploy from GitHub repo"**
3. 选择你刚创建的仓库
4. Railway 会自动检测 Dockerfile 并开始构建
5. 构建完成后自动部署

### 3. 配置域名

- Railway 会自动分配一个 `*.up.railway.app` 域名
- 项目已内置 Railway 环境兼容，无需手动配置授权

### 4. 配置定时任务

项目有两个定时任务需要定期执行：

**清理超时订单**（每 5 分钟）：
```
GET https://your-domain/cron/cron_dd.php?key=95dg666&type=1
GET https://your-domain/cron/cron_dd.php?key=95dg666&type=2
```

**更新代挂状态**（每天一次）：
```
GET https://your-domain/api/cron.php?type=dg&key=95dg666
```

可以用 cron-job.org（免费）设置定时请求。

## 文件说明

| 文件 | 说明 |
|------|------|
| Dockerfile | Docker 构建配置（PHP 7.4 + Nginx + SQLite） |
| nginx.conf | Nginx 配置 |
| railway.toml | Railway 部署配置 |
| database_sqlite.sql | SQLite 数据库结构（自动导入） |
| 95dg/config.php | 数据库配置（SQLite 模式下保留但不使用） |

## 注意事项

- 数据库文件保存在 `data/cloud_dagu.db`（Docker 容器内）
- 如果需要持久化数据，可以在 Railway 中挂载 Volume 到 `/var/www/html/data`
- 支付回调需要公网域名，Railway 默认域名可用
- 首次启动会自动从 database_sqlite.sql 导入表结构和初始数据