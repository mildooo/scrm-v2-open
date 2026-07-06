# SCRM V2 Open · WeChat Work CRM Open Source

<p align="center">
  <img src="assets/logo.svg" alt="SCRM V2 Open" width="120" />
</p>

<p align="center">
  <strong>An open-source WeChat Work CRM foundation based on ThinkPHP 8 + Vue 3</strong><br>
  Customer Management · Channel Codes · Welcome Messages · Tags · Dashboard
</p>

<p align="center">
  <a href="README.md">简体中文</a> ·
  <a href="docs/en/getting-started.md">Getting Started</a> ·
  <a href="docs/en/architecture.md">Architecture</a> ·
  <a href="docs/upgrade-to-pro.md">Upgrade to Pro</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/license-AGPL--3.0-blue.svg" alt="License" />
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg" alt="PHP" />
  <img src="https://img.shields.io/badge/Vue-3.4-42B883.svg" alt="Vue" />
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1.svg" alt="MySQL" />
  <img src="https://img.shields.io/github/stars/3mw/scrm-v2-open?style=social" alt="Stars" />
</p>

---

## What is this

**SCRM V2 Open** is the open-source simplified version of [AI-SCRM Customer Growth Engine](https://scrm.3mw.com.cn) (企微 AI-SCRM 智能客户增长引擎).

The full version is a **WeChat Work AI-SCRM project delivery foundation** that covers customer operations, WeChat Work integration, channel codes, SOP automation, group operations, AI reception, AI scripting, customer scoring, and data dashboards. It's designed for outsourcing companies, private domain operations teams, and SaaS entrepreneurs for secondary development or private deployment.

This open-source version keeps only **5 core modules**, about 1500 lines of code, **startable in 5 minutes**.

> For a comparison of features between the full version and the open-source version, see the [Upgrade Path](#-upgrade-path).

## ✨ Demo

- Live Demo: <https://demo.scrm.3mw.com.cn> (Account: demo / 123456)
- 3-minute Demo Video: <https://github.com/3mw/scrm-v2-open/releases>
- Screenshots: <https://github.com/3mw/scrm-v2-open/tree/main/assets/screenshots>

## 🚀 5-Minute Quick Start

### Option 1: Docker (Recommended)

```bash
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open
docker-compose up -d
```

Access:
- Admin Panel: <http://localhost:8080>
- API Service: <http://localhost:8000>

Default account: `admin` / `admin123`

### Option 2: Manual Installation

Requirements: **PHP 8.1+ · MySQL 8.0+ · Node.js 18+ · Composer**

```bash
# 1. Clone
git clone https://github.com/3mw/scrm-v2-open.git
cd scrm-v2-open

# 2. Backend
cd server
composer install
cp .env.example .env
# Edit .env with your database config
php think migrate:run
php think seed:run
php think run

# 3. Frontend
cd ../admin
npm install
npm run dev
```

Visit <http://localhost:5173>

## 📦 Features

| Module | Status | Description |
|--------|--------|-------------|
| Customer Management | ✅ | CRUD + list + detail + source |
| Customer Tags | ✅ | Create + bind + color |
| Channel Codes | ✅ | Generate + scan statistics |
| Welcome Messages | ✅ | Basic config + trigger |
| Dashboard | ✅ | Customer count / source distribution / today new |
| WeChat Work Integration | 🚧 Pro | Staff sync / customer sync / callback |
| SOP Automation | 🚧 Pro | Nodes / delays / tasks |
| AI Reception | 🚧 Pro | Knowledge base / script / scoring |
| Group Operations | 🚧 Pro | Group fission / solitaire / group SOP |
| Moments | 🚧 Pro | Publish / sync / statistics |
| Smart Sheets | 🚧 Pro | Field mapping / sync |
| Billing | 🚧 Pro | Balance / transactions / recharge |

🚧 = Pro/Enterprise feature, see [Upgrade Path](#-upgrade-path)

## 🏗️ Tech Stack

- **Backend**: PHP 8.1+ · ThinkPHP 8 · MySQL 8 · Redis (optional)
- **Frontend**: Vue 3.4 · TypeScript · Vite 5 · Element Plus · Pinia
- **Deployment**: Docker · Linux · BaoTa · 1Panel
- **CI**: GitHub Actions (PHP CS Fixer + ESLint + Vitest)

## 📁 Project Structure

```
scrm-v2-open/
├── server/                  # Backend (ThinkPHP 8)
├── admin/                   # Frontend (Vue 3 + Vite)
├── sql/                     # Database
├── docs/                    # Documentation
├── docker-compose.yml
├── .github/                 # CI / Issue templates
├── assets/                  # Static assets
├── LICENSE                  # AGPL-3.0
├── CHANGELOG.md
└── README.md
```

## 📈 Upgrade Path

| Version | Features | Price | Target |
|---------|----------|-------|--------|
| **Open (OSS)** | Customer + Tag + Channel + Welcome + Dashboard | 🆓 Free | Learning / Personal |
| **Pro (Dev)** | Open + WeChat + SOP + AI + Group + Marketing | 💰 ¥2,999-9,999 | Dev / Small Team / Outsourcing |
| **Enterprise** | Pro + 4 industry templates + 5 industry Agents + Training | 💼 ¥15,000+ | Outsourcing Co. / SaaS / Operators |

### What You Get When Upgrading

**Open → Pro**
- ✅ Full WeChat Work integration (staff / customer / tag / group / callback)
- ✅ SOP automation (nodes / conditions / delays / tasks)
- ✅ AI capabilities (reception / knowledge / script / scoring)
- ✅ Group operations (fission / solitaire / group SOP)
- ✅ Marketing tools (Moments / mass messaging / sensitive words / keyword reply)
- ✅ Data dashboard (multi-dimensional analysis / ROI / attribution)
- ✅ Multi-tenant / SaaS architecture
- ✅ Complete deployment docs (Linux + Docker + BaoTa)
- ✅ Secondary dev docs (architecture / database / flowcharts)
- ✅ 30-day ticket support
- ✅ 1-year free upgrade

**Pro → Enterprise**
- ✅ 4 industry demo data (e-commerce / education / medical / B2B)
- ✅ 5 industry Agent templates
- ✅ Project delivery toolkit (requirements / deploy / training / acceptance / ops)
- ✅ 90-day ticket + 1-on-1 remote training (1 session)
- ✅ 2-year free upgrade
- ✅ Multi-project commercial license
- ✅ Industry solution whitepapers

### How to Upgrade

- WeChat: `zmildo` (note "Upgrade Pro/Enterprise")
- Email: [sales@3mw.com.cn](mailto:sales@3mw.com.cn)
- Full version demo: <https://scrm.3mw.com.cn>

## 🎯 Who is this for

- 🧑‍💻 **Individual developers**: Learn ThinkPHP 8 + Vue 3 with a real project
- 🏢 **Outsourcing companies**: Evaluate SCRM delivery foundation quality
- 🛒 **Private domain teams**: Build internal customer management tools
- 📚 **Training institutions**: Use as enterprise SCRM teaching case
- 🚀 **SaaS entrepreneurs**: Validate SCRM product prototype

## ⚠️ Who is this NOT for

- ❌ Companies wanting direct commercial use (please purchase Pro/Enterprise license)
- ❌ Users needing full WeChat/SOP/AI features (please use full version)
- ❌ Projects that cannot accept AGPL license (please use MIT-licensed alternatives)

## 🤝 Contributing

PRs and Issues are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before submitting.

- 🐛 Bug Reports: [Issues](https://github.com/3mw/scrm-v2-open/issues)
- 💡 Feature Requests: [Discussions](https://github.com/3mw/scrm-v2-open/discussions)
- 🔧 Pull Requests: [Pull Requests](https://github.com/3mw/scrm-v2-open/pulls)

## 📄 License

This project is licensed under [AGPL-3.0](LICENSE).

TL;DR:
- ✅ Learn, modify, use privately
- ✅ Use in personal projects (no public service)
- ❌ Cannot use commercially with closed source
- ❌ Must open-source your modifications when providing SaaS
- 💼 For commercial use, please purchase [Pro / Enterprise license](https://scrm.3mw.com.cn)

## 🌟 Star History

If this project helps you, please give it a Star!

[![Star History Chart](https://api.star-history.com/svg?repos=3mw/scrm-v2-open&type=Date)](https://star-history.com/#3mw/scrm-v2-open&Date)

## 📞 Contact

- 🌐 Website: <https://scrm.3mw.com.cn>
- 📧 Email: [sales@3mw.com.cn](mailto:sales@3mw.com.cn)
- 💬 WeChat: `zmildo` (note "OSS")
- 🐛 Issues: <https://github.com/3mw/scrm-v2-open/issues>

---

**Sanmou Culture** · Let private domain operations happen automatically
