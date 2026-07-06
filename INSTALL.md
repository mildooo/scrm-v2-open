# INSTALL.md · 一键安装脚本

> 给最懒的人准备的脚本

## Windows (PowerShell)

```powershell
# 1. 克隆仓库
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. 创建环境配置
Copy-Item server/.env.example server/.env
Copy-Item admin/.env.development admin/.env

# 3. 启动 Docker（需要先安装 Docker Desktop）
docker compose up -d

# 4. 等待 30 秒后访问
Start-Sleep -Seconds 30
Start-Process "http://localhost:8080"
```

## Linux / macOS (Bash)

```bash
# 1. 克隆仓库
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. 创建环境配置
cp server/.env.example server/.env
cp admin/.env.development admin/.env

# 3. 启动 Docker
docker compose up -d

# 4. 等待并访问
sleep 30
open http://localhost:8080    # macOS
xdg-open http://localhost:8080 # Linux
```

## 手动安装（不用 Docker）

```bash
# 1. 克隆
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. 导入数据库
mysql -u root -p < sql/install.sql

# 3. 启动后端
cd server
cp .env.example .env
# 编辑 .env 修改数据库密码
composer install
php think run &

# 4. 启动前端
cd ../admin
cp .env.development .env
npm install
npm run dev
```

## 验证安装

```bash
# 检查后端
curl http://localhost:8000/

# 应该返回：
# {"name":"SCRM V2 Open API","version":"1.0.0","docs":"https://github.com/3mw/scrm-v2-open"}

# 检查登录
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

## 默认账号

- 用户名：`admin`
- 密码：`admin123`

⚠️ **生产环境请务必修改！**
