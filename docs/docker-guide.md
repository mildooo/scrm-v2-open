# Docker 联调指南

> 解决 Docker 容器间的网络联通问题

## 一、容器架构

```
┌─────────────────────────────────────────────┐
│  Docker Bridge Network (scrm-net)            │
│                                              │
│  ┌──────────┐    ┌──────────┐    ┌────────┐ │
│  │  admin   │───▶│  server  │───▶│ mysql  │ │
│  │  (前端)  │    │  (后端)  │    │ (数据库)│ │
│  │  :80     │    │  :9000   │    │ :3306  │ │
│  └──────────┘    └──────────┘    └────────┘ │
│       │                                      │
│       │          ┌──────────┐                │
│       └─────────▶│  redis   │                │
│                  │  (缓存)  │                │
│                  │  :6379   │                │
│                  └──────────┘                │
└─────────────────────────────────────────────┘
       │
       │ 宿主机端口映射
       ▼
   127.0.0.1:8080  → admin:80
   127.0.0.1:8000  → server:9000
```

## 二、容器间通信

### 2.1 关键点

**容器内通信用「服务名」，宿主机通信用「localhost」**。

| 场景 | 主机 | 端口 |
|------|------|------|
| 浏览器访问前端 | `localhost` | 8080 |
| 浏览器访问后端 | `localhost` | 8000 |
| 前端 → 后端 | `server` | 9000 |
| 后端 → MySQL | `mysql` | 3306 |
| 后端 → Redis | `redis` | 6379 |

### 2.2 为什么这样设计

- 容器有自己的网络栈
- Docker Compose 会把所有服务加入 `scrm-net` 网络
- 同一网络内的服务可以用「服务名」互相访问（DNS）
- 宿主机通过端口映射访问容器

## 三、调试技巧

### 3.1 进入容器

```bash
# 后端
docker compose exec server sh

# 前端
docker compose exec admin sh

# MySQL
docker compose exec mysql bash

# Redis
docker compose exec redis sh
```

### 3.2 查看容器 IP

```bash
docker inspect scrm-server | grep IPAddress
# 输出类似："IPAddress": "172.18.0.3"
```

### 3.3 测试容器间连通性

```bash
# 在 server 容器内
docker compose exec server sh
ping -c 3 mysql    # 测试到 MySQL
ping -c 3 redis    # 测试到 Redis

# 测端口
nc -zv mysql 3306
nc -zv redis 6379
```

### 3.4 查看容器日志

```bash
# 实时
docker compose logs -f server

# 最近 100 行
docker compose logs --tail 100 server

# 多个服务
docker compose logs -f server mysql
```

### 3.5 重新构建

```bash
# 强制重新构建（代码更新后）
docker compose up -d --build

# 只重建某个服务
docker compose up -d --build server
```

## 四、常见问题

### Q1: 前端访问后端 404 / CORS 错误

**原因**：前端用了 `localhost:8000`，但容器内 `localhost` 是前端自己。

**解决**：

修改 `admin/nginx.conf`：
```nginx
location /api {
    proxy_pass http://server:9000;  # 用服务名，不是 localhost
    ...
}
```

或者修改 `admin/vite.config.ts`：
```typescript
proxy: {
  '/api': {
    target: 'http://server:9000',  # Docker 网络内
    changeOrigin: true,
  }
}
```

### Q2: 后端连不上 MySQL

**原因**：`.env` 里 `DB_HOST` 写成了 `127.0.0.1`。

**解决**：
```bash
# server/.env (在容器内)
DB_HOST=mysql  # 不是 127.0.0.1
```

### Q3: MySQL 容器重启后数据丢失

**原因**：没有挂载数据卷。

**解决**：在 `docker-compose.yml` 中确认：
```yaml
volumes:
  - mysql_data:/var/lib/mysql  # 命名卷
```

**查看数据卷**：
```bash
docker volume ls
docker volume inspect scrm-v2-open_mysql_data
```

### Q4: 端口冲突

**原因**：宿主机 3306/6379/8080/8000 被占用。

**解决**：修改 `docker-compose.yml`：
```yaml
ports:
  - "13306:3306"  # 宿主机 13306 → 容器 3306
```

### Q5: 启动慢 / 卡住

**原因**：MySQL 首次启动需要初始化。

**解决**：查看日志：
```bash
docker compose logs -f mysql
# 看到 "ready for connections" 表示就绪
```

### Q6: 修改代码后没生效

**解决**：
```bash
# 后端：重启容器
docker compose restart server

# 前端：开发模式有热重载，生产模式需要重新构建
docker compose up -d --build admin
```

## 五、生产环境配置调整

### 5.1 不要暴露数据库端口到宿主机

修改 `docker-compose.yml`，删除 MySQL 的 `ports`：
```yaml
mysql:
  # 删除 ports
  # ports:
  #   - "3306:3306"
```

只保留后端 → MySQL 容器内通信。

### 5.2 关闭 debug 模式

```yaml
server:
  environment:
    APP_DEBUG: "false"
```

### 5.3 修改 JWT Secret

```yaml
server:
  environment:
    JWT_SECRET: your-random-32-char-string-here
```

生成随机密钥：
```bash
openssl rand -hex 32
```

### 5.4 资源限制

```yaml
services:
  server:
    deploy:
      resources:
        limits:
          cpus: '1.0'
          memory: 1G
  mysql:
    deploy:
      resources:
        limits:
          cpus: '0.5'
          memory: 512M
```

## 六、性能调优

### 6.1 MySQL 配置

创建 `docker/mysql/conf.d/custom.cnf`：
```ini
[mysqld]
innodb_buffer_pool_size = 256M
max_connections = 100
slow_query_log = 1
long_query_time = 2
```

挂载到容器：
```yaml
mysql:
  volumes:
    - ./docker/mysql/conf.d:/etc/mysql/conf.d
```

### 6.2 PHP-FPM 优化

`server/Dockerfile` 添加：
```dockerfile
RUN { \
    echo 'pm.max_children = 20'; \
    echo 'pm.start_servers = 5'; \
    echo 'pm.min_spare_servers = 2'; \
    echo 'pm.max_spare_servers = 8'; \
} > /usr/local/etc/php-fpm.d/zz-custom.conf
```

### 6.3 前端构建优化

- 启用 Gzip 压缩（Nginx）
- 启用 HTTP/2
- 配置静态资源 CDN

## 七、回滚方案

```bash
# 1. 备份当前数据
docker compose exec mysql mysqldump -uroot -proot123456 scrm_v2_open > backup.sql

# 2. 拉取上一个版本
git checkout v1.0.0

# 3. 重新启动
docker compose down
docker compose up -d --build

# 4. 恢复数据
cat backup.sql | docker compose exec -T mysql mysql -uroot -proot123456 scrm_v2_open
```

## 八、CI/CD 集成

参考 [.github/workflows/ci.yml](../.github/workflows/ci.yml)：

- push → 自动构建镜像
- tag → 自动发布到 Docker Hub
- main → 自动部署到测试环境

## 九、获取帮助

- 🐛 [GitHub Issues](https://github.com/3mw/scrm-v2-open/issues)
- 📖 [Docker 官方文档](https://docs.docker.com/compose/)
- 📖 [ThinkPHP 8 文档](https://doc.thinkphp.cn/v8_0/)
- 💬 微信：zmildo
