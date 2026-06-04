-- 自动初始化脚本（Railway 部署用）
-- 插入站点授权记录
INSERT INTO 95_data (u1, u2, mb, fj, miyao, api_qx, api_key) 
VALUES ('PLACEHOLDER_DOMAIN', '', 1, 1, 'railway_secret', 1, 'your_api_key')
ON DUPLICATE KEY UPDATE u1='PLACEHOLDER_DOMAIN';

-- 确保 95_chaoji 表有记录
INSERT INTO 95_chaoji (id) VALUES (1) ON DUPLICATE KEY UPDATE id=1;