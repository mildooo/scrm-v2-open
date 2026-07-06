# 架构设计

> 理解 SCRM V2 Open 的代码组织与设计原则

## 一、整体架构

### 1.1 分层架构

```
┌─────────────────────────────────────────┐
│  Frontend (Vue 3 + Vite + Element Plus) │
│  Views / Components / API / Router       │
└────────────────┬────────────────────────┘
                 │ HTTP/JSON
                 ▼
┌─────────────────────────────────────────┐
│  Backend (ThinkPHP 8)                    │
│  ┌─────────────────────────────────┐    │
│  │ Controller (路由 / 参数校验)     │    │
│  └────────────┬────────────────────┘    │
│  ┌────────────▼────────────────────┐    │
│  │ Service (业务逻辑)               │    │
│  └────────────┬────────────────────┘    │
│  ┌────────────▼────────────────────┐    │
│  │ Model (数据操作)                 │    │
│  └────────────┬────────────────────┘    │
└───────────────┼─────────────────────────┘
                ▼
┌─────────────────────────────────────────┐
│  MySQL 8.0 (5 张表)                     │
└─────────────────────────────────────────┘
```

### 1.2 核心设计原则

| 原则 | 实践 |
|------|------|
| **简单优先** | 开源版只有 5 张表，20 个接口，避免过度设计 |
| **约定优于配置** | ThinkPHP 8 + Vue 3 默认约定，零配置启动 |
| **可读性** | 中文方法名 + 中文注释，降低二开门槛 |
| **可二开** | 业务逻辑都在 Service 层，方便扩展 |
| **可测试** | Service 层无 HTTP 依赖，可单元测试 |

## 二、后端架构

### 2.1 目录结构

```
server/
├── app/
│   ├── controller/        # 控制器层
│   │   ├── Customer.php           # 客户管理
│   │   ├── Tag.php                # 标签管理
│   │   ├── ChannelCode.php        # 渠道活码
│   │   ├── Welcome.php            # 欢迎语
│   │   ├── Dashboard.php          # 数据看板
│   │   └── Auth.php               # 登录鉴权
│   │
│   ├── service/           # 业务服务层
│   │   ├── CustomerService.php
│   │   ├── TagService.php
│   │   ├── ChannelCodeService.php
│   │   ├── WelcomeService.php
│   │   ├── DashboardService.php
│   │   └── AuthService.php
│   │
│   ├── model/             # 数据模型
│   │   ├── Customer.php
│   │   ├── Tag.php
│   │   ├── ChannelCode.php
│   │   ├── Welcome.php
│   │   └── Admin.php
│   │
│   ├── middleware/        # 中间件
│   │   ├── Auth.php              # JWT 鉴权
│   │   ├── Cors.php              # 跨域
│   │   └── RequestLog.php        # 请求日志
│   │
│   └── BaseController.php # 基础控制器
│
├── config/                # 配置
│   ├── app.php
│   ├── database.php
│   ├── route.php
│   └── ...
│
├── route/                 # 路由
│   └── app.php
│
├── public/                # 入口
│   └── index.php
│
├── runtime/               # 运行时（日志、缓存）
│
├── .env.example           # 环境变量示例
├── composer.json          # 依赖
└── think                  # CLI 入口
```

### 2.2 请求生命周期

```
1. HTTP 请求进入 public/index.php
2. 加载 .env 配置
3. 经过中间件链：
   - Cors 跨域
   - RequestLog 请求日志
   - Auth 鉴权（除登录接口外）
4. 路由匹配到 Controller
5. Controller 接收参数，调用 Service
6. Service 处理业务逻辑，调用 Model
7. Model 操作数据库
8. 返回结果 → 序列化 JSON → 响应客户端
```

### 2.3 命名规范

| 类型 | 规范 | 示例 |
|------|------|------|
| 类名 | 大驼峰 | `CustomerService` |
| 方法名 | 小驼峰 | `getCustomerList()` |
| 变量名 | 小驼峰 | `$customerList` |
| 常量 | 全大写下划线 | `MAX_CUSTOMER_COUNT` |
| 表名 | 小写下划线 | `scrm_open_customer` |
| 字段 | 小写下划线 | `create_time` |
| 路由 | 小写中划线 | `/customer/list` |

### 2.4 统一响应格式

```json
{
  "code": 0,
  "msg": "success",
  "data": { ... },
  "timestamp": 1690000000
}
```

- `code: 0` 成功，其他失败
- `msg` 提示信息
- `data` 业务数据
- `timestamp` 服务器时间（前端可用于校时）

### 2.5 错误处理

```php
// Service 层抛出业务异常
throw new FailException('客户不存在');

// Controller 层不需要 try-catch，统一由异常处理中间件捕获
// 客户端收到：
{
  "code": 1001,
  "msg": "客户不存在",
  "data": null
}
```

错误码约定：
- `0` 成功
- `1xxx` 通用错误（参数错误、未登录等）
- `2xxx` 业务错误（客户不存在、库存不足等）
- `5xxx` 服务器错误（数据库、第三方接口等）

## 三、前端架构

### 3.1 目录结构

```
admin/
├── src/
│   ├── views/             # 页面
│   │   ├── customer/
│   │   │   ├── List.vue           # 客户列表
│   │   │   └── Detail.vue        # 客户详情
│   │   ├── tag/
│   │   ├── channel/
│   │   ├── welcome/
│   │   ├── dashboard/
│   │   └── login/
│   │
│   ├── components/        # 通用组件
│   │   ├── PageHeader.vue
│   │   ├── DataCard.vue
│   │   └── UpgradeBanner.vue      # 升级提示横幅
│   │
│   ├── api/               # API 封装
│   │   ├── customer.ts
│   │   ├── tag.ts
│   │   ├── channel.ts
│   │   ├── welcome.ts
│   │   ├── dashboard.ts
│   │   └── request.ts             # axios 封装
│   │
│   ├── router/            # 路由
│   │   └── index.ts
│   │
│   ├── stores/            # Pinia 状态管理
│   │   ├── user.ts                # 用户信息
│   │   └── app.ts                 # 全局应用
│   │
│   ├── utils/             # 工具
│   │   ├── auth.ts                # token 存储
│   │   └── format.ts              # 格式化
│   │
│   ├── styles/            # 样式
│   │   ├── index.scss
│   │   └── variables.scss
│   │
│   ├── App.vue
│   ├── main.ts
│   └── vite-env.d.ts
│
├── public/                # 静态资源
├── index.html
├── vite.config.ts
├── tsconfig.json
└── package.json
```

### 3.2 路由设计

```
/login                          登录
/                               工作台（看板）
/customer                       客户列表
/customer/:id                   客户详情
/tag                            标签管理
/channel                        渠道活码
/welcome                        欢迎语
/settings                       系统设置（开源版简化）
```

### 3.3 状态管理

```typescript
// stores/user.ts
export const useUserStore = defineStore('user', {
  state: () => ({
    token: localStorage.getItem('token') || '',
    userInfo: {} as AdminInfo
  }),
  actions: {
    async login(form) { ... },
    async fetchUserInfo() { ... },
    logout() { ... }
  }
})
```

### 3.4 API 封装

```typescript
// api/request.ts
const request = axios.create({
  baseURL: import.meta.env.VITE_API_BASE,
  timeout: 15000
})

// 请求拦截：自动加 token
request.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// 响应拦截：统一处理错误
request.interceptors.response.use(
  response => response.data,
  error => {
    if (error.response?.status === 401) {
      // 跳转登录
    }
    return Promise.reject(error)
  }
)
```

## 四、数据库设计

### 4.1 表关系

```
scrm_open_admin (管理员)
       │
       │ (无外键关联，开源版简化)
       │
       ▼
scrm_open_customer (客户) ◄──┐
       │                      │
       │ tag (逗号分隔)         │ source
       │                      │
       ▼                      ▼
scrm_open_tag (标签)    scrm_open_channel_code (渠道活码)
                              │
                              │ welcome_id
                              ▼
                       scrm_open_welcome (欢迎语)
```

**设计取舍**：
- 标签存为客户表的一个字段（`tag` varchar），而非独立关联表
  - 优点：查询快、简单
  - 缺点：无法做标签的多维度统计（需要 JOIN）
- 渠道活码和欢迎语独立表，但通过 ID 关联（无外键约束）
  - 优点：删表不影响其他功能
  - 缺点：需手动维护一致性

### 4.2 字段约定

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| `id` | int unsigned | ✅ | 主键 |
| `create_time` | int unsigned | ✅ | 创建时间（Unix 时间戳） |
| `update_time` | int unsigned | ✅ | 更新时间 |
| `delete_time` | int unsigned | ❌ | 软删除时间（仅部分表） |
| `status` | tinyint | ✅ | 状态：0禁用 1正常 |
| `sort` | int | ❌ | 排序权重，越大越靠前 |

### 4.3 时间存储

- **统一使用 Unix 时间戳（int unsigned）**，不用 datetime
- 优点：跨时区、查询快、序列化无歧义
- 前后端约定：API 返回 int，前端用 `dayjs().format()` 格式化

## 五、关键流程

### 5.1 登录流程

```
用户输入账号密码
    ↓
POST /api/auth/login
    ↓
AuthController.login()
    ↓
AuthService.login() {
  1. 根据 username 查询 admin
  2. password_verify() 校验密码
  3. 生成 JWT token (payload: { id, username, exp })
  4. 返回 token + userInfo
}
    ↓
前端存储 token 到 localStorage
    ↓
后续请求自动加 Authorization: Bearer <token>
    ↓
AuthMiddleware 校验 token 有效性
    ↓
通过 → 进入 Controller
失败 → 返回 401
```

### 5.2 客户列表查询

```
GET /api/customer?page=1&page_size=20&keyword=zhang&tag=1
    ↓
CustomerController.list()
    ↓
CustomerService.getPage() {
  1. 参数校验（page >= 1）
  2. 构造查询条件：
     - keyword: name LIKE %keyword% OR phone LIKE %keyword%
     - tag: 简化版只支持单个 tag 过滤（用 LIKE 匹配）
  3. 关联查询来源信息（JOIN channel_code）
  4. 分页
  5. 格式化 tag id → tag name
  6. 返回 list + total + page
}
    ↓
前端渲染表格
```

### 5.3 渠道活码扫码流程（开源版模拟）

> 开源版没有真实企微对接，这里只演示数据流

```
GET /c/{code}  (扫描二维码跳转)
    ↓
ChannelCodeController.scan() {
  1. 根据 code 查询活码
  2. channel_code.scan_count + 1
  3. 记录扫码日志（开源版简化：直接返回欢迎页面）
  4. 返回欢迎页面 URL（携带 code 参数）
}
    ↓
前端欢迎页面
    ↓
用户填写信息（姓名 + 手机号）提交
    ↓
POST /api/customer {
  name, phone, source: code
}
    ↓
CustomerService.create() {
  1. 校验手机号格式
  2. 检查手机号是否已存在
  3. 插入客户记录（自动绑定 source = code）
  4. channel_code.customer_count + 1
}
    ↓
返回成功
```

> **完整版**这里会调用企业微信 API、触发欢迎语、记录行为日志等。

## 六、安全设计

### 6.1 鉴权

- 使用 **JWT**（HS256），payload 包含 `id`、`username`、`exp`
- Token 有效期：24 小时
- 存储位置：前端 `localStorage`
- 后端中间件自动校验，白名单接口：`/api/auth/login`

### 6.2 密码

- 使用 `password_hash()`（bcrypt 算法）
- cost = 10（默认）
- 不在日志中打印明文密码

### 6.3 SQL 注入

- **100% 使用参数绑定**，禁止字符串拼接
```php
// ✅ 正确
Db::name('customer')->where('id', $id)->find();

// ❌ 错误
Db::query("SELECT * FROM customer WHERE id = $id");
```

### 6.4 XSS

- 前端：Element Plus 默认转义，禁止 `v-html`
- 后端：响应统一 JSON 序列化，不返回 HTML 片段

### 6.5 CSRF

- ThinkPHP 内置 CSRF Token
- 管理后台接口默认开启
- 前后端分离项目可通过 CORS 替代（更轻量）

### 6.6 CORS

```php
// middleware/Cors.php
'Access-Control-Allow-Origin' => env('cors.allowed_origins', '*'),
'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
'Access-Control-Max-Age' => '86400',
```

生产环境建议把 `Allow-Origin` 改为具体域名。

## 七、性能优化

### 7.1 数据库
- 关键字段建索引（`phone`、`source`、`create_time`）
- 列表查询用 `LIMIT` 分页，避免 `SELECT *`
- 复杂统计用 `EXPLAIN` 分析，避免全表扫描

### 7.2 缓存
- 标签列表、客户来源等字典数据缓存 5 分钟
- 看板数据缓存 1 分钟
- 使用 `think-cache` 组件（File / Redis 驱动）

### 7.3 前端
- 路由懒加载
- Element Plus 按需引入
- 列表虚拟滚动（超过 100 条时）
- 图片懒加载

## 八、与完整版的关系

开源版是完整版的**最小可用子集**，代码组织、命名规范、目录结构与完整版保持一致：

| 对比 | 开源版 | 完整版 |
|------|--------|--------|
| 表数量 | 5 | 60+ |
| 控制器 | 6 | 80+ |
| 服务 | 6 | 200+ |
| 模块 | 5 | 30+ |
| 代码行数 | 1500 | 50000+ |

升级时，Service/Model 层几乎可以 1:1 复用，只需补全 Controller 和新增的 Service。

---

## 下一步

- [二开指南](custom-development.md) - 学会定制开发
- [升级路径](upgrade-to-pro.md) - 升级到完整版
- [API 文档](api.md) - 完整接口说明（待补充）
