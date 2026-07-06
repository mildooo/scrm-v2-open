# API 接口文档

> SCRM V2 Open 后端接口规范

## 一、基础信息

- **Base URL**：`http://localhost:8000/api`
- **协议**：HTTP/1.1，JSON over UTF-8
- **认证方式**：JWT Bearer Token
- **数据格式**：`Content-Type: application/json`

## 二、统一响应格式

所有接口（无论成功失败）都返回以下结构：

```json
{
  "code": 0,
  "msg": "success",
  "data": {},
  "timestamp": 1700000000
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| `code` | int | 0=成功，其他=失败 |
| `msg` | string | 提示信息 |
| `data` | object/array | 业务数据 |
| `timestamp` | int | 服务器 Unix 时间戳 |

### 2.1 错误码约定

| 错误码 | 含义 | 说明 |
|--------|------|------|
| 0 | 成功 | |
| 1001 | 参数错误 | 缺少必填字段或格式不对 |
| 1002 | 未登录 | Token 缺失或过期 |
| 1003 | 无权限 | 当前用户无权操作 |
| 2001 | 资源不存在 | 客户/标签/活码等不存在 |
| 2002 | 数据冲突 | 手机号重复、名称已存在等 |
| 5000 | 服务器错误 | 内部异常，联系管理员 |

## 三、鉴权流程

### 3.1 登录获取 Token

```http
POST /api/auth/login
Content-Type: application/json

{
  "username": "admin",
  "password": "admin123"
}
```

**响应**：
```json
{
  "code": 0,
  "msg": "登录成功",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
      "id": 1,
      "username": "admin",
      "name": "超级管理员",
      "role": "admin",
      "role_text": "超级管理员"
    }
  },
  "timestamp": 1700000000
}
```

### 3.2 携带 Token

所有需要鉴权的接口，必须在 Header 中携带：

```http
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

### 3.3 Token 过期

Token 默认有效期 24 小时。过期后接口返回 401：

```json
{
  "code": 1002,
  "msg": "登录已过期，请重新登录",
  "data": null,
  "timestamp": 1700000000
}
```

前端需要拦截 401 自动跳转到登录页。

## 四、接口清单

### 4.1 鉴权模块

#### 登录
- **接口**：`POST /api/auth/login`
- **鉴权**：否
- **参数**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | username | string | ✅ | 账号 |
  | password | string | ✅ | 密码 |

#### 当前用户
- **接口**：`GET /api/auth/userinfo`
- **鉴权**：是
- **响应**：
```json
{
  "code": 0,
  "data": {
    "id": 1,
    "username": "admin",
    "name": "超级管理员",
    "role": "admin",
    "role_text": "超级管理员",
    "last_login_time": 1700000000,
    "last_login_ip": "127.0.0.1"
  }
}
```

#### 退出登录
- **接口**：`POST /api/auth/logout`
- **鉴权**：是
- **说明**：前端清除 token 即可

#### 修改密码
- **接口**：`POST /api/auth/password`
- **鉴权**：是
- **参数**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | old_password | string | ✅ | 原密码 |
  | new_password | string | ✅ | 新密码（≥6 位） |

### 4.2 客户模块

#### 客户列表
- **接口**：`GET /api/customer/list`
- **鉴权**：是
- **Query 参数**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | page | int | 否 | 页码，默认 1 |
  | page_size | int | 否 | 每页大小，默认 20，最大 100 |
  | keyword | string | 否 | 关键词（姓名/手机/微信）|
  | tag | int | 否 | 标签 ID |
  | source | string | 否 | 渠道活码 code |
  | start_time | int | 否 | 创建开始时间戳 |
  | end_time | int | 否 | 创建结束时间戳 |

- **响应**：
```json
{
  "code": 0,
  "data": {
    "list": [
      {
        "id": 1,
        "name": "张三",
        "phone": "13800138001",
        "wechat": "zhangsan_wx",
        "gender": 1,
        "gender_text": "男",
        "avatar": "",
        "source": "DY2026",
        "source_name": "抖音渠道",
        "tag": "1,2",
        "tag_names": [
          {"id": 1, "name": "新客户", "color": "#409EFF"},
          {"id": 2, "name": "高意向", "color": "#67C23A"}
        ],
        "remark": "抖音引流",
        "status": 1,
        "create_time": 1700000000,
        "update_time": 1700000000
      }
    ],
    "total": 10,
    "page": 1,
    "page_size": 20,
    "total_pages": 1
  }
}
```

#### 客户详情
- **接口**：`GET /api/customer/detail/{id}`
- **鉴权**：是
- **响应**：单个客户对象（同列表中的 item）

#### 新增客户
- **接口**：`POST /api/customer/create`
- **鉴权**：是
- **Body**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | name | string | ✅ | 姓名（≤50 字符）|
  | phone | string | ✅ | 手机号（11 位，1 开头）|
  | wechat | string | 否 | 微信号 |
  | gender | int | 否 | 性别：0未知 1男 2女 |
  | source | string | 否 | 来源活码 code |
  | tag | string/array | 否 | 标签 ID（数组或逗号分隔字符串）|
  | remark | string | 否 | 备注 |
  | avatar | string | 否 | 头像 URL |

- **响应**：
```json
{
  "code": 0,
  "msg": "创建成功",
  "data": {"id": 11}
}
```

#### 更新客户
- **接口**：`POST /api/customer/update/{id}`
- **鉴权**：是
- **Body**：同新增，字段可选

#### 删除客户
- **接口**：`DELETE /api/customer/delete/{id}`
- **鉴权**：是
- **说明**：软删除，可在数据库恢复

### 4.3 标签模块

#### 全部标签
- **接口**：`GET /api/tag/all`
- **鉴权**：是
- **响应**：
```json
{
  "code": 0,
  "data": [
    {"id": 1, "name": "新客户", "color": "#409EFF", "sort": 100, "create_time": 1700000000},
    {"id": 2, "name": "高意向", "color": "#67C23A", "sort": 90, "create_time": 1700000000}
  ]
}
```

#### 标签详情
- **接口**：`GET /api/tag/detail/{id}`

#### 新增标签
- **接口**：`POST /api/tag/create`
- **Body**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | name | string | ✅ | 标签名（唯一）|
  | color | string | 否 | 颜色（hex），不填随机 |
  | sort | int | 否 | 排序，越大越靠前 |

#### 更新标签
- **接口**：`POST /api/tag/update/{id}`

#### 删除标签
- **接口**：`DELETE /api/tag/delete/{id}`
- **说明**：删除后客户表中的 tag 字段仍保留历史 ID，不影响

### 4.4 渠道活码

#### 活码列表
- **接口**：`GET /api/channel/list`
- **Query**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | page | int | 否 | 页码 |
  | page_size | int | 否 | 每页 |
  | keyword | string | 否 | 名称/code 模糊 |
  | status | int | 否 | 0 禁用 / 1 启用 |

#### 全部启用活码
- **接口**：`GET /api/channel/all`
- **说明**：下拉框用，无分页

#### 活码详情
- **接口**：`GET /api/channel/detail/{id}`

#### 新增活码
- **接口**：`POST /api/channel/create`
- **Body**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | name | string | ✅ | 活码名称 |
  | code | string | 否 | 活码值，不填自动生成 |
  | type | int | 否 | 类型：1 单人 / 2 多人 |
  | welcome_id | int | 否 | 关联欢迎语 ID |
  | status | int | 否 | 0/1 |

#### 更新活码
- **接口**：`POST /api/channel/update/{id}`

#### 删除活码
- **接口**：`DELETE /api/channel/delete/{id}`

### 4.5 欢迎语

#### 全部欢迎语
- **接口**：`GET /api/welcome/all`
- **响应**：按优先级降序

#### 欢迎语详情
- **接口**：`GET /api/welcome/detail/{id}`

#### 新增欢迎语
- **接口**：`POST /api/welcome/create`
- **Body**：
  | 字段 | 类型 | 必填 | 说明 |
  |------|------|------|------|
  | name | string | ✅ | 名称 |
  | content | string | ✅ | 内容（≤500 字符）|
  | trigger_type | int | 否 | 1 客户添加 / 2 渠道活码 |
  | match_rule | string | 否 | 匹配规则（JSON 字符串）|
  | priority | int | 否 | 优先级，默认 0 |
  | status | int | 否 | 0/1 |

#### 更新欢迎语
- **接口**：`POST /api/welcome/update/{id}`

#### 删除欢迎语
- **接口**：`DELETE /api/welcome/delete/{id}`

### 4.6 数据看板

#### 综合看板
- **接口**：`GET /api/dashboard/overview`
- **响应**：
```json
{
  "code": 0,
  "data": {
    "customer_total": 10,
    "customer_today": 0,
    "channel_total": 3,
    "tag_total": 5,
    "source_distribution": [
      {"source": "PYQ2026", "count": 4},
      {"source": "DY2026", "count": 4},
      {"source": "XHS2026", "count": 2}
    ],
    "tag_distribution": [
      {"tag_id": 1, "name": "新客户", "color": "#409EFF", "count": 7},
      {"tag_id": 2, "name": "高意向", "color": "#67C23A", "count": 4}
    ],
    "channel_ranking": [
      {"id": 3, "name": "朋友圈渠道", "code": "PYQ2026", "scan_count": 215, "customer_count": 178},
      {"id": 1, "name": "抖音渠道", "code": "DY2026", "scan_count": 128, "customer_count": 95}
    ],
    "trend_7days": [
      {"date": "2026-06-30", "count": 0},
      {"date": "2026-07-01", "count": 0},
      ...
      {"date": "2026-07-06", "count": 10}
    ]
  }
}
```

## 五、错误码速查

| HTTP | 业务 code | 场景 |
|------|-----------|------|
| 200 | 0 | 成功 |
| 400 | 1001 | 参数错误 |
| 401 | 1002 | Token 无效/过期 |
| 403 | 1003 | 权限不足 |
| 404 | 2001 | 资源不存在 |
| 409 | 2002 | 数据冲突 |
| 500 | 5000 | 服务器异常 |

## 六、调用示例

### 6.1 cURL

```bash
# 登录
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# 带 token 查询
curl http://localhost:8000/api/customer/list?page=1&page_size=10 \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."

# 创建客户
curl -X POST http://localhost:8000/api/customer/create \
  -H "Authorization: Bearer xxx" \
  -H "Content-Type: application/json" \
  -d '{"name":"测试","phone":"13900139000","source":"DY2026"}'
```

### 6.2 JavaScript (fetch)

```javascript
// 登录
const loginRes = await fetch('http://localhost:8000/api/auth/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ username: 'admin', password: 'admin123' })
})
const { data } = await loginRes.json()
const token = data.token

// 查询客户
const customerRes = await fetch('http://localhost:8000/api/customer/list?page=1', {
  headers: { Authorization: `Bearer ${token}` }
})
const customerData = await customerRes.json()
console.log(customerData.data.list)
```

### 6.3 Python (requests)

```python
import requests

BASE = 'http://localhost:8000/api'

# 登录
r = requests.post(f'{BASE}/auth/login', json={
    'username': 'admin',
    'password': 'admin123'
})
token = r.json()['data']['token']

# 查询
headers = {'Authorization': f'Bearer {token}'}
r = requests.get(f'{BASE}/customer/list', 
                 params={'page': 1, 'page_size': 10},
                 headers=headers)
print(r.json()['data']['list'])
```

## 七、性能与限制

- 接口超时：15s
- 上传文件：暂未实现（开源版不含文件上传）
- 分页上限：每页最大 100 条
- 限流：开源版未实现，生产环境建议在 Nginx 层加

## 八、下一步

- 部署文档：[deploy.md](deploy.md)
- 二开文档：[custom-development.md](custom-development.md)
- 升级完整版：[upgrade-to-pro.md](upgrade-to-pro.md)
