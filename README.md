# SCRM V2 Open · 企业微信 SCRM 开源版

<p align="center">
  <img src="assets/logo.svg" alt="SCRM V2 Open" width="120" />
</p>

<p align="center">
  <strong>基于 ThinkPHP 8 + Vue 3 的企业微信 SCRM 开源底座</strong><br>
  客户管理 · 渠道活码 · 欢迎语 · 标签 · 数据看板
</p>

<p align="center">
  <a href="README.en.md">English</a> ·
  <a href="docs/getting-started.md">快速开始</a> ·
  <a href="docs/architecture.md">架构设计</a> ·
  <a href="docs/upgrade-to-pro.md">升级到完整版</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/license-AGPL--3.0-blue.svg" alt="License" />
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg" alt="PHP" />
  <img src="https://img.shields.io/badge/Vue-3.4-42B883.svg" alt="Vue" />
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1.svg" alt="MySQL" />
  <img src="https://img.shields.io/github/stars/3mw/scrm-v2-open?style=social" alt="Stars" />
</p>

---

## 这是什么

**SCRM V2 Open** 是 [企微 AI-SCRM 智能客户增长引擎](https://scrm.3mw.com.cn) 的开源简化版。

完整版是一套企业微信 AI-SCRM **项目交付底座**，覆盖客户运营、企微接入、渠道活码、SOP 自动化、群运营、AI 接待、AI 话术、客户评分和数据看板，适合外包公司、私域代运营团队和 SaaS 创业团队做二开交付或私有化部署。

开源版只保留 **5 个最核心模块**，代码量约 1500 行，**5 分钟可启动**。

> 完整版与开源版的能力对比，请看 [升级路径](#-升级路径)。

## ✨ 演示

- 在线 Demo：<https://demo.scrm.3mw.com.cn> （账号 demo / 123456）
- 3 分钟演示视频：<https://github.com/3mw/scrm-v2-open/releases>
- 真实截图：<https://github.com/3mw/scrm-v2-open/tree/main/assets/screenshots>

## 🚀 5 分钟启动

### 方式一：Docker（推荐）

```bash
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open
docker-compose up -d
```

访问：
- 管理后台：<http://localhost:8080>
- API 服务：<http://localhost:8000>

默认账号：`admin` / `admin123`

### 方式二：手动安装

环境要求：**PHP 8.1+ · MySQL 8.0+ · Node.js 18+ · Composer**

```bash
# 1. 克隆仓库
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. 后端
cd server
composer install
cp .env.example .env
# 修改 .env 中的数据库配置
php think migrate:run
php think seed:run
php think run

# 3. 前端
cd ../admin
npm install
npm run dev
```

访问 <http://localhost:5173>

## 📦 功能模块

| 模块 | 状态 | 说明 |
|------|------|------|
| 客户管理 | ✅ | 增删改查 + 列表 + 详情 + 来源 |
| 客户标签 | ✅ | 创建 + 绑定 + 颜色 |
| 渠道活码 | ✅ | 生成 + 扫码统计 |
| 欢迎语 | ✅ | 基础配置 + 触发 |
| 数据看板 | ✅ | 客户数 / 来源分布 / 今日新增 |
| 企微接入 | 🚧 完整版 | 员工同步 / 客户同步 / 回调 |
| SOP 自动化 | 🚧 完整版 | 节点 / 延迟 / 任务 |
| AI 接待 | 🚧 完整版 | 知识库 / 话术 / 评分 |
| 群运营 | 🚧 完整版 | 群裂变 / 接龙 / 群 SOP |
| 朋友圈 | 🚧 完整版 | 发布 / 同步 / 统计 |
| 智能表格 | 🚧 完整版 | 字段映射 / 同步 |
| 计费系统 | 🚧 完整版 | 余额 / 流水 / 充值 |

🚧 = 完整版功能，详见 [升级路径](#-升级路径)

## 🏗️ 技术栈

- **后端**：PHP 8.1+ · ThinkPHP 8 · MySQL 8 · Redis（可选）
- **前端**：Vue 3.4 · TypeScript · Vite 5 · Element Plus · Pinia
- **部署**：Docker · Linux · 宝塔 · 1Panel
- **CI**：GitHub Actions（PHP CS Fixer + ESLint + Vitest）

## 📁 目录结构

```
scrm-v2-open/
├── server/                  # 后端（ThinkPHP 8）
│   ├── app/
│   │   ├── controller/      # 控制器
│   │   ├── service/         # 业务服务
│   │   ├── model/           # 数据模型
│   │   └── middleware/      # 中间件
│   ├── config/              # 配置
│   ├── route/               # 路由
│   ├── public/              # 入口
│   ├── composer.json
│   └── .env.example
├── admin/                   # 前端（Vue 3 + Vite）
│   ├── src/
│   │   ├── views/           # 页面
│   │   ├── api/             # API 封装
│   │   ├── components/      # 组件
│   │   ├── router/          # 路由
│   │   └── stores/          # Pinia
│   ├── package.json
│   └── vite.config.ts
├── sql/
│   ├── install.sql          # 极简版安装
│   └── seed.sql             # 演示数据
├── docs/                    # 文档
│   ├── getting-started.md
│   ├── architecture.md
│   ├── custom-development.md
│   └── upgrade-to-pro.md
├── docker-compose.yml
├── .github/
│   ├── workflows/ci.yml
│   └── ISSUE_TEMPLATE/
├── assets/                  # 静态资源
├── LICENSE                  # AGPL-3.0
├── CHANGELOG.md
└── README.md
```

## 📈 升级路径

| 版本 | 功能 | 价格 | 适合 |
|------|------|------|------|
| **Open（开源）** | 客户 + 标签 + 活码 + 欢迎语 + 看板 | 🆓 免费 | 学习 / 体验 / 个人项目 |
| **Pro（二开版）** | Open + 企微 + SOP + AI + 群运营 + 营销 | 💰 ¥2,999-9,999 | 开发者 / 小团队 / 外包接单 |
| **Enterprise（项目版）** | Pro + 4 行业模板 + 5 行业 Agent + 培训 + 联调 | 💼 ¥15,000+ | 外包公司 / SaaS 创业 / 私域代运营 |

### 升级能获得什么

**Open → Pro**
- ✅ 完整企业微信对接（员工 / 客户 / 标签 / 群 / 回调）
- ✅ SOP 自动化（节点 / 条件 / 延迟 / 任务）
- ✅ AI 能力（接待 / 知识库 / 话术 / 评分）
- ✅ 群运营（裂变 / 接龙 / 群 SOP）
- ✅ 营销工具（朋友圈 / 群发 / 敏感词 / 关键词回复）
- ✅ 数据看板（多维分析 / 营销 ROI / 渠道归因）
- ✅ 多租户 / SaaS 架构
- ✅ 完整部署文档（Linux + Docker + 宝塔）
- ✅ 二开文档（架构 / 数据库 / 流程图）
- ✅ 30 天工单支持
- ✅ 1 年免费升级

**Pro → Enterprise**
- ✅ 4 个行业 demo 数据（私域电商 / 教培 / 医美 / B2B）
- ✅ 5 个行业 Agent 模板
- ✅ 项目交付工具包（需求 / 部署 / 培训 / 验收 / 运维）
- ✅ 90 天工单 + 1v1 远程培训 1 次
- ✅ 2 年免费升级
- ✅ 多项目商用授权
- ✅ 行业解决方案白皮书

### 如何升级

- 微信咨询：`zmildo` （备注「升级 Pro/Enterprise」）
- 邮箱：[sales@3mw.com.cn](mailto:sales@3mw.com.cn)
- 完整版演示：<https://scrm.3mw.com.cn>

## 🎯 适合谁用

- 🧑‍💻 **个人开发者**：学习 ThinkPHP 8 + Vue 3 的实战项目
- 🏢 **外包公司**：评估 SCRM 项目交付底座的质量
- 🛒 **私域团队**：搭建内部客户管理工具
- 📚 **培训机构**：作为企业级 SCRM 教学案例
- 🚀 **SaaS 创业者**：验证 SCRM 方向的产品原型

## ⚠️ 不适合谁

- ❌ 想直接商用的企业（请购买 Pro/Enterprise 商用授权）
- ❌ 需要完整企微/SOP/AI 能力的（请使用完整版）
- ❌ 不接受 AGPL 协议的（请使用 MIT 协议的同类产品）

## 🤝 贡献

欢迎 PR / Issue。在提交之前请阅读 [CONTRIBUTING.md](CONTRIBUTING.md)。

- 🐛 Bug 反馈：[Issues](https://github.com/3mw/scrm-v2-open/issues)
- 💡 功能建议：[Discussions](https://github.com/3mw/scrm-v2-open/discussions)
- 🔧 提交代码：[Pull Requests](https://github.com/3mw/scrm-v2-open/pulls)

## 📄 协议

本项目基于 [AGPL-3.0](LICENSE) 协议开源。

简单说：
- ✅ 可以学习、修改、私下使用
- ✅ 可以用于个人项目（不公开提供服务）
- ❌ 不能闭源后商用
- ❌ 提供 SaaS 服务时必须开源你的修改
- 💼 商用请购买 [Pro / Enterprise 授权](https://scrm.3mw.com.cn)

## 🌟 Star 历史

如果这个项目对你有帮助，欢迎 Star 支持！

[![Star History Chart](https://api.star-history.com/svg?repos=3mw/scrm-v2-open&type=Date)](https://star-history.com/#3mw/scrm-v2-open&Date)

## 📞 联系方式

- 🌐 官网：<https://scrm.3mw.com.cn>
- 📧 邮箱：[sales@3mw.com.cn](mailto:sales@3mw.com.cn)
- 💬 微信：`zmildo`（备注「开源」）
- 🐛 Issue：<https://github.com/3mw/scrm-v2-open/issues>

---

**三谋文化** · 让私域运营，自动发生
