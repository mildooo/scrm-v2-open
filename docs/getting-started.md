# 快速开始

> 5 分钟跑通 SCRM V2 Open

## 一、环境要求

| 工具 | 版本 | 说明 |
|------|------|------|
| PHP | 8.1+ | 必须开启 PDO、mbstring、json 扩展 |
| MySQL | 8.0+ | 或 MariaDB 10.6+ |
| Composer | 2.0+ | PHP 依赖管理 |
| Node.js | 18+ | 前端构建 |
| npm / pnpm | 任意 | 前端包管理 |

> 推荐：使用 Docker 一键启动，无需手动配置环境

## 二、方式一：Docker 启动（推荐）

### 1. 克隆仓库
```bash
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open
```

### 2. 启动服务
```bash
docker-compose up -d
```

启动包含：
- MySQL 8.0（端口 3306）
- Redis 7.0（端口 6379）
- 后端 PHP-FPM（端口 9000）
- Nginx（端口 8000）
- 前端 dev server（端口 8080）

### 3. 访问
- 管理后台：<http://localhost:8080>
- API 服务：<http://localhost:8000>
- 默认账号：`admin` / `admin123`

### 4. 停止服务
```bash
docker-compose down
```

### 5. 重置数据
```bash
docker-compose down -v
docker-compose up -d
```

## 三、方式二：手动安装

### 1. 克隆仓库
```bash
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open
```

### 2. 初始化数据库
```bash
# 创建数据库
mysql -u root -p
CREATE DATABASE scrm_v2_open DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# 导入 SQL
mysql -u root -p scrm_v2_open < sql/install.sql
```

### 3. 配置后端
```bash
cd server
cp .env.example .env

# 编辑 .env，填入数据库密码
# DB_HOST=127.0.0.1
# DB_NAME=scrm_v2_open
# DB_USER=root
# DB_PASSWORD=your_password

composer install

# 启动服务
php think run
```

后端跑在 <http://localhost:8000>

### 4. 启动前端
```bash
cd admin
npm install
npm run dev
```

前端跑在 <http://localhost:5173>

### 5. 登录
打开 <http://localhost:5173>，使用 `admin` / `admin123` 登录

## 四、宝塔面板部署（生产环境）

### 1. 创建站点
- 域名：`scrm.your-domain.com`
- PHP 版本：8.1
- 数据库：MySQL 8.0

### 2. 上传代码
- 把 `server/` 目录上传到站点根目录
- 把 `admin/dist/` 目录上传到 `public/admin/` 子目录

### 3. 导入数据库
- 宝塔面板 → 数据库 → 导入
- 选择 `sql/install.sql`

### 4. 配置 .env
- 编辑站点根目录的 `.env`
- 修改数据库配置

### 5. 配置 Nginx
- 在站点配置中添加：
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location /admin {
    alias /www/wwwroot/scrm.your-domain.com/public/admin;
    try_files $uri $uri/ /admin/index.html;
}
```

### 6. 构建前端
```bash
cd admin
npm install
npm run build
# 把 dist/ 目录上传到 public/admin/
```

## 五、常见问题

### Q1: 登录提示"账号或密码错误"
A: 检查 `scrm_open_admin` 表，确认 `admin` 记录存在。或者重新导入 `install.sql`。

### Q2: 接口返回 500 错误
A: 查看 `server/runtime/log/` 下的日志，常见原因：
- 数据库连接失败（检查 .env）
- 表不存在（重新导入 install.sql）
- 字段缺失（升级过老版本）

### Q3: 前端页面空白
A: 检查浏览器控制台：
- 跨域错误 → 后端 CORS 配置
- 404 错误 → nginx 配置
- 接口 500 → 后端日志

### Q4: Docker 启动失败
A:
- 端口冲突：修改 `docker-compose.yml` 端口映射
- 内存不足：MySQL 至少 1G 内存
- 镜像拉取慢：配置 Docker 镜像加速器

### Q5: 升级到 Pro/Enterprise
A: 请访问 <https://scrm.3mw.com.cn> 或微信联系 `zmildo`。

## 六、下一步

- 阅读 [架构设计](architecture.md) 了解代码组织
- 阅读 [二开指南](custom-development.md) 开始定制开发
- 阅读 [升级路径](upgrade-to-pro.md) 了解完整版能力

## 七、获取帮助

- 🐛 [提交 Issue](https://github.com/3mw/scrm-v2-open/issues)
- 💬 [加入讨论](https://github.com/3mw/scrm-v2-open/discussions)
- 📧 邮件：sales@3mw.com.cn
- 💬 微信：zmildo
