# 二开指南

> 学会在 SCRM V2 Open 基础上定制开发

## 一、开发环境搭建

### 1.1 推荐工具

| 工具 | 推荐 | 说明 |
|------|------|------|
| IDE | VS Code / PhpStorm | 后端用 PhpStorm 更友好 |
| 数据库工具 | Navicat / TablePlus | 可视化操作 MySQL |
| API 调试 | Postman / Apifox | 接口测试 |
| Git 工具 | SourceTree / Fork | 可视化 Git |
| 终端 | Windows Terminal / iTerm2 | 提升效率 |

### 1.2 VS Code 推荐插件

- **PHP**：`PHP Intelephense`、`PHP CS Fixer`
- **Vue**：`Volar`、`Vue 3 Snippets`
- **格式化**：`Prettier`、`ESLint`
- **Git**：`GitLens`、`Git Graph`

### 1.3 启动开发环境

```bash
# 后端：使用 thinkphp 内置 server（支持热重载）
cd server
composer install
php think run  # 监听 8000

# 前端：使用 vite dev server（支持热重载）
cd admin
npm install
npm run dev  # 监听 5173
```

## 二、添加新功能

### 2.1 完整流程（以"客户备注"为例）

#### Step 1: 数据库变更
```sql
-- 准备 SQL（sql/upgrade_1.1.0.sql）
ALTER TABLE `scrm_open_customer` 
ADD COLUMN `note` varchar(500) NOT NULL DEFAULT '' COMMENT '备注' AFTER `remark`;
```

#### Step 2: 更新 Model
```php
// app/model/Customer.php
class Customer extends Model
{
    protected $name = 'customer';
    protected $pk = 'id';
    // 允许批量赋值的字段
    protected $field = [
        'id', 'name', 'phone', 'wechat', 'gender',
        'avatar', 'source', 'tag', 'remark', 'note',  // 新增
        'status', 'create_time', 'update_time'
    ];
}
```

#### Step 3: 更新 Service
```php
// app/service/CustomerService.php
class CustomerService
{
    public function getPage(array $params): array
    {
        // ... 现有逻辑
        // 新增 note 字段返回
    }
    
    public function updateNote(int $id, string $note): bool
    {
        return Customer::update(['note' => $note], ['id' => $id]);
    }
}
```

#### Step 4: 添加 Controller 接口
```php
// app/controller/Customer.php
public function updateNote(int $id): \think\Response
{
    $note = $this->request->post('note', '');
    $result = $this->customerService->updateNote($id, $note);
    return $result ? success('更新成功') : fail('更新失败');
}
```

#### Step 5: 注册路由
```php
// route/app.php
Route::post('customer/:id/note', 'Customer/updateNote');
```

#### Step 6: 前端 API 封装
```typescript
// admin/src/api/customer.ts
export const updateNote = (id: number, note: string) => {
  return request.post(`/api/customer/${id}/note`, { note })
}
```

#### Step 7: 前端页面调用
```vue
<!-- admin/src/views/customer/Detail.vue -->
<template>
  <el-form-item label="备注">
    <el-input v-model="form.note" type="textarea" :rows="3" />
    <el-button @click="handleSaveNote">保存</el-button>
  </el-form-item>
</template>

<script setup>
const handleSaveNote = async () => {
  await updateNote(customerId, form.note)
  ElMessage.success('保存成功')
}
</script>
```

## 三、扩展客户表字段

### 3.1 场景
给客户增加"行业"字段，用于行业化运营。

### 3.2 实现

```sql
-- sql/upgrade_1.2.0.sql
ALTER TABLE `scrm_open_customer`
ADD COLUMN `industry` varchar(50) NOT NULL DEFAULT '' COMMENT '行业',
ADD COLUMN `level` tinyint NOT NULL DEFAULT 1 COMMENT '客户等级：1普通 2VIP 3SVIP';
```

### 3.3 模型更新

```php
// app/model/Customer.php
protected $field = [
    // ... 原有字段
    'industry', 'level'
];

// 类型转换
protected $type = [
    'level' => 'integer',
    'gender' => 'integer',
    'status' => 'integer'
];
```

### 3.4 控制器参数

```php
public function create(): \think\Response
{
    $data = $this->request->only([
        'name', 'phone', 'wechat', 'gender',
        'source', 'tag', 'remark',
        'industry', 'level'  // 新增
    ]);
    
    // 校验
    validate(CustomerValidate::class)->check($data);
    
    $id = $this->customerService->create($data);
    return success('创建成功', ['id' => $id]);
}
```

### 3.5 校验器

```php
// app/validate/CustomerValidate.php
class CustomerValidate extends Validate
{
    protected $rule = [
        'name'  => 'require|max:50',
        'phone' => 'require|mobile',
        'industry' => 'in:ecommerce,education,medical,b2b,other',
        'level' => 'in:1,2,3'
    ];
    
    protected $message = [
        'name.require' => '姓名必填',
        'phone.mobile' => '手机号格式错误',
        'industry.in' => '行业类型不支持',
    ];
}
```

## 四、添加新模块

### 4.1 场景
增加"客户跟进记录"模块。

### 4.2 数据库

```sql
-- sql/upgrade_1.3.0.sql
CREATE TABLE `scrm_open_follow` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '客户ID',
  `type` tinyint NOT NULL DEFAULT 1 COMMENT '跟进方式：1电话 2微信 3到访 4其他',
  `content` text NOT NULL COMMENT '跟进内容',
  `next_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '下次跟进时间',
  `admin_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '跟进人',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_customer_id` (`customer_id`),
  KEY `idx_next_time` (`next_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4.3 完整文件清单

```
app/
├── controller/Follow.php           # 新建
├── service/FollowService.php       # 新建
├── model/Follow.php                # 新建
└── validate/FollowValidate.php     # 新建

admin/src/
├── views/follow/
│   ├── List.vue
│   └── Create.vue
├── api/follow.ts                   # 新建
└── router/index.ts                 # 加路由
```

### 4.4 路由注册

```php
// route/app.php
Route::group('follow', function () {
    Route::get('list', 'Follow/list');
    Route::post('create', 'Follow/create');
    Route::get('detail/:id', 'Follow/detail');
    Route::post('update/:id', 'Follow/update');
    Route::delete('delete/:id', 'Follow/delete');
});
```

### 4.5 前端路由

```typescript
// admin/src/router/index.ts
{
  path: '/follow',
  name: 'Follow',
  component: () => import('@/views/follow/List.vue'),
  meta: { title: '跟进记录', icon: 'chat-dot-round' }
}
```

## 五、对接企业微信

> 开源版不含企微对接，这里是接入思路

### 5.1 准备工作

1. 申请企业微信：<https://work.weixin.qq.com>
2. 创建"自建应用"，获取 `corpid` 和 `secret`
3. 配置回调域名、JS-SDK 域名
4. 准备 OAuth 授权登录

### 5.2 接入点

```php
// app/service/WecomService.php
class WecomService
{
    public function getAccessToken(): string
    {
        // 缓存到 Redis，避免重复获取
        $token = Cache::get('wecom_access_token');
        if (!$token) {
            $result = Http::get('https://qyapi.weixin.qq.com/cgi-bin/gettoken', [
                'corpid' => config('wecom.corpid'),
                'corpsecret' => config('wecom.contact_secret')
            ]);
            $token = $result['access_token'];
            Cache::set('wecom_access_token', $token, 7000); // 2 小时
        }
        return $token;
    }
    
    public function syncCustomers(): int
    {
        $token = $this->getAccessToken();
        $result = Http::post('https://qyapi.weixin.qq.com/cgi-bin/externalcontact/get_external_contact_list', [
            'access_token' => $token,
            // ...
        ]);
        // 解析 + 写入 scrm_open_customer
    }
}
```

> 完整对接需要大量工作，建议直接使用 Pro 版。

## 六、对接 AI 能力

### 6.1 OpenAI 兼容接口

```php
// app/service/AiService.php
class AiService
{
    public function chat(string $message, string $systemPrompt = ''): string
    {
        $response = Http::post(config('ai.base_url') . '/chat/completions', [
            'model' => config('ai.model'),
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $message]
            ]
        ], [
            'Authorization' => 'Bearer ' . config('ai.api_key'),
            'timeout' => 30
        ]);
        
        return $response['choices'][0]['message']['content'] ?? '';
    }
    
    public function scoreCustomer(array $customerData): array
    {
        $prompt = "基于以下客户数据，给出 0-100 的意向评分和理由：\n";
        $prompt .= json_encode($customerData, JSON_UNESCAPED_UNICODE);
        
        $result = $this->chat($prompt, '你是客户意向分析专家，输出 JSON 格式：{"score": 0, "reason": ""}');
        return json_decode($result, true);
    }
}
```

### 6.2 配置

```php
// config/ai.php
return [
    'base_url' => env('ai.base_url', 'https://api.deepseek.com/v1'),
    'api_key' => env('ai.api_key', ''),
    'model' => env('ai.model', 'deepseek-chat'),
    'timeout' => 30
];
```

## 七、测试

### 7.1 单元测试

```php
// tests/Feature/CustomerTest.php
class CustomerTest extends TestCase
{
    public function testCreateCustomer()
    {
        $service = new CustomerService();
        $id = $service->create([
            'name' => '测试客户',
            'phone' => '13800138000',
            'source' => 'TEST'
        ]);
        $this->assertGreaterThan(0, $id);
    }
    
    public function testDuplicatePhone()
    {
        $this->expectException(FailException::class);
        $service = new CustomerService();
        $service->create([
            'name' => '客户1',
            'phone' => '13800138000',
        ]);
        $service->create([
            'name' => '客户2',
            'phone' => '13800138000',  // 重复
        ]);
    }
}
```

### 7.2 API 测试（Apifox）

```yaml
name: 创建客户
method: POST
url: /api/customer
headers:
  Authorization: Bearer {{token}}
body:
  name: 测试
  phone: 13800138000
  source: TEST
expected:
  code: 0
  data.id: 存在
```

## 八、上线 Checklist

- [ ] 关闭 debug 模式（`.env` 中 `APP_DEBUG = false`）
- [ ] 修改默认密码（`admin/admin123`）
- [ ] 启用 HTTPS
- [ ] 配置 CORS 允许具体域名
- [ ] 数据库开启慢查询日志
- [ ] 日志目录权限（runtime 可写）
- [ ] 配置定时任务（清理日志、统计）
- [ ] 备份策略（数据库每日备份）
- [ ] 监控告警（5xx 错误上报）

## 九、获取帮助

- 🐛 [GitHub Issues](https://github.com/3mw/scrm-v2-open/issues)
- 💬 [GitHub Discussions](https://github.com/3mw/scrm-v2-open/discussions)
- 📧 邮件：sales@3mw.com.cn
- 💬 微信：zmildo
- 💼 [Pro/Enterprise 商务咨询](../docs/upgrade-to-pro.md)

## 十、代码贡献

如果你开发了新功能想贡献回社区：

1. Fork 仓库
2. 创建 feature 分支：`git checkout -b feature/xxx`
3. 提交代码：`git commit -m "feat: xxx"`
4. 推送分支：`git push origin feature/xxx`
5. 创建 Pull Request

我们会在 7 个工作日内 review。
