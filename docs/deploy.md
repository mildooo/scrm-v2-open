# 部署指南

> SCRM V2 Open 生产环境部署方案

## 一、部署方案选择

| 方案 | 难度 | 适合 |
|------|------|------|
| Docker Compose | ⭐ | 测试 / 小流量 / 个人项目 |
| 宝塔面板 | ⭐⭐ | 国内中小项目 / 不熟悉 Linux |
| 1Panel | ⭐⭐ | 国内中小项目 / 现代面板 |
| 手动 Linux | ⭐⭐⭐ | 生产环境 / 大流量 |

## 二、方案一：Docker Compose（推荐）

### 2.1 前置要求

- 服务器：1 核 2G 内存起
- 系统：Ubuntu 20.04+ / CentOS 7+ / Debian 11+
- Docker 20.10+
- Docker Compose 2.0+

### 2.2 安装 Docker

```bash
# Ubuntu / Debian
curl -fsSL https://get.docker.com | bash
systemctl enable docker
systemctl start docker

# 安装 docker compose 插件
apt install docker-compose-plugin -y
```

### 2.3 部署步骤

```bash
# 1. 克隆代码
cd /opt
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. 修改 docker-compose.yml（如需）
# 默认端口：前端 8080，后端 8000

# 3. 启动
docker compose up -d

# 4. 查看日志
docker compose logs -f

# 5. 检查状态
docker compose ps
```

### 2.4 访问

- 管理后台：`http://your-server-ip:8080`
- API：`http://your-server-ip:8000`

### 2.5 反向代理（Nginx）

创建 `/etc/nginx/sites-available/scrm.conf`：

```nginx
server {
    listen 80;
    server_name scrm.your-domain.com;

    # 前端
    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    # API 转发（可选）
    location /api {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
    }
}
```

启用：
```bash
ln -s /etc/nginx/sites-available/scrm.conf /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

### 2.6 HTTPS（Let's Encrypt）

```bash
apt install certbot python3-certbot-nginx -y
certbot --nginx -d scrm.your-domain.com
```

### 2.7 升级

```bash
cd /opt/scrm-v2-open
git pull
docker compose down
docker compose up -d --build
```

### 2.8 数据备份

```bash
# 备份 MySQL
docker exec scrm-mysql mysqldump -uroot -proot123456 scrm_v2_open > backup_$(date +%Y%m%d).sql

# 定时备份（crontab）
0 2 * * * docker exec scrm-mysql mysqldump -uroot -proot123456 scrm_v2_open > /backup/scrm_$(date +\%Y\%m\%d).sql
```

## 三、方案二：宝塔面板

### 3.1 安装宝塔

```bash
# CentOS
yum install -y wget && wget -O install.sh http://download.bt.cn/install/install_6.0.sh && sh install.sh

# Ubuntu
wget -O install.sh http://download.bt.cn/install/install-ubuntu_6.0.sh && sudo bash install.sh
```

### 3.2 安装环境

在宝塔面板「软件商店」安装：
- Nginx 1.22+
- MySQL 8.0
- PHP 8.1
- Composer 2.0
- Node.js 18+（用于本地构建前端）

### 3.3 创建站点

1. 宝塔面板 → 网站 → 添加站点
2. 域名：`scrm.your-domain.com`
3. PHP 版本：8.1
4. 数据库：MySQL（记录用户名密码）

### 3.4 部署后端

```bash
# 1. 上传 server/ 目录到站点根目录（用宝塔文件管理器或 scp）

# 2. SSH 登录服务器
cd /www/wwwroot/scrm.your-domain.com

# 3. 复制环境配置
cp .env.example .env
vim .env  # 修改数据库密码

# 4. 安装依赖
composer install --no-dev

# 5. 导入数据库
# 宝塔面板 → 数据库 → 导入 → 选择 sql/install.sql
```

### 3.5 配置 Nginx

宝塔面板 → 网站 → 设置 → 配置文件，添加：

```nginx
# 禁止访问敏感文件
location ~ ^/(\.user.ini|\.htaccess|\.git|\.env|\.svn) {
    return 404;
}

# 伪静态（ThinkPHP）
location / {
    if (!-e $request_filename){
        rewrite  ^(.*)$  /index.php?s=$1  last;   break;
    }
}

# API 转发（如果前后端分离部署）
location /api {
    # 同站部署不需要
}
```

### 3.6 部署前端

```bash
# 在本地构建（推荐）
cd admin
npm install
npm run build

# 把 dist/ 目录上传到 /www/wwwroot/scrm.your-domain.com/public/admin/
```

修改前端 `.env.production`：
```
VITE_API_BASE=/api
```

### 3.7 启动后端

宝塔面板 → 网站 → 设置 → 「网站目录」：
- 运行目录：选择 `/public`
- 关闭「防跨站攻击」

宝塔面板 → 软件商店 → PHP 8.1 → 设置 → 禁用函数：
- 取消禁用：`putenv`

### 3.8 配置定时任务

宝塔面板 → 计划任务：
```bash
# 每天凌晨清理日志
0 3 * * * find /www/wwwroot/scrm.your-domain.com/runtime/log -name "*.log" -mtime +7 -delete
```

## 四、方案三：手动 Linux

### 4.1 系统准备

```bash
# CentOS
yum update -y
yum install -y epel-release yum-utils
yum install -y http://rpms.remirepo.net/enterprise/remi-release-7.rpm
yum-config-manager --enable remi-php81
yum install -y php php-cli php-fpm php-mysqlnd php-mbstring php-bcmath php-json php-zip php-curl

# Ubuntu
apt update
apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-curl php8.1-xml php8.1-zip
```

### 4.2 安装 Composer

```bash
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

### 4.3 安装 MySQL

```bash
# CentOS
yum install -y mysql-server
systemctl start mysqld
mysql_secure_installation

# Ubuntu
apt install -y mysql-server
```

### 4.4 部署代码

```bash
# 1. 创建目录
mkdir -p /var/www/scrm
cd /var/www/scrm

# 2. 上传/克隆代码
git clone https://github.com/3mw/scrm-v2-open.git .

# 3. 配置后端
cd server
cp .env.example .env
composer install --no-dev --optimize-autoloader
```

### 4.5 配置 PHP-FPM

`/etc/php-fpm.d/www.conf`：
```ini
listen = /run/php-fpm/www.sock
user = nginx
group = nginx
pm = dynamic
pm.max_children = 20
pm.start_servers = 5
pm.min_spare_servers = 2
pm.max_spare_servers = 5
```

### 4.6 配置 Nginx

`/etc/nginx/conf.d/scrm.conf`：
```nginx
server {
    listen 80;
    server_name scrm.your-domain.com;
    root /var/www/scrm/server/public;
    index index.php;

    access_log /var/log/nginx/scrm-access.log;
    error_log /var/log/nginx/scrm-error.log;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php-fpm/www.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 4.7 启动服务

```bash
systemctl enable php-fpm nginx mysqld
systemctl start php-fpm nginx mysqld
```

### 4.8 防火墙

```bash
# CentOS
firewall-cmd --permanent --add-service=http
firewall-cmd --permanent --add-service=https
firewall-cmd --reload

# Ubuntu
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable
```

## 五、上线检查清单

- [ ] 修改默认密码（admin/admin123）
- [ ] 修改 JWT_SECRET 为强随机字符串
- [ ] APP_DEBUG 设置为 false
- [ ] 数据库密码使用强密码
- [ ] CORS 配置为具体域名（不要 *）
- [ ] 启用 HTTPS
- [ ] 配置数据库自动备份
- [ ] 配置日志清理
- [ ] 配置监控告警
- [ ] 检查文件权限（www-data 不可写）
- [ ] 关闭 phpinfo
- [ ] 限制 PHP 函数（exec、system 等）

## 六、监控建议

- **Uptime**：UptimeRobot / Uptime Kuma
- **日志**：Sentry / Bugsnag
- **性能**：Prometheus + Grafana
- **数据库**：Percona Monitoring

## 七、故障排查

### Q: 502 Bad Gateway
A: 检查 PHP-FPM 是否启动：`systemctl status php-fpm`

### Q: 500 错误
A: 查看日志：`tail -f /var/log/nginx/scrm-error.log`

### Q: 接口超时
A: 检查 `php.ini` 中 `max_execution_time`

### Q: 数据库连接失败
A: 检查 `.env` 中 `DB_HOST`（容器内用 `mysql` 而不是 `127.0.0.1`）

## 八、获取帮助

- 🐛 [GitHub Issues](https://github.com/3mw/scrm-v2-open/issues)
- 📧 邮件：sales@3mw.com.cn
- 💬 微信：zmildo
- 💼 [升级到完整版（包含企业级部署）](upgrade-to-pro.md)
