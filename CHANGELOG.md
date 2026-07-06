# Changelog

All notable changes to SCRM V2 Open will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned
- 群管理基础功能（仅群列表 + 群成员）
- 客户跟进记录
- 数据导出（CSV）

## [1.0.0] - 2026-07-XX

### Added
- ✨ 客户管理（增删改查 + 列表分页 + 详情 + 来源追踪）
- ✨ 客户标签（创建 + 绑定 + 解绑 + 颜色标记）
- ✨ 渠道活码（生成唯一 code + 扫码统计 + 客户归属）
- ✨ 欢迎语（基础配置 + 触发 + 状态管理）
- ✨ 数据看板（客户总数 / 来源分布 / 今日新增 / 标签分布）
- ✨ Docker 一键启动（docker-compose）
- ✨ GitHub Actions CI（PHP CS Fixer + ESLint + Vitest）
- ✨ 完整中英双语文档
- ✨ 演示数据 seed（10 个客户 / 5 个标签 / 3 个活码）

### Technical
- 后端：ThinkPHP 8.0 + PHP 8.1+
- 前端：Vue 3.4 + TypeScript 5.3 + Vite 5.0 + Element Plus 2.5
- 数据库：MySQL 8.0（兼容 MariaDB 10.6+）
- 缓存：Redis 7.0（可选，不强依赖）
- 协议：AGPL-3.0

### Security
- 基础 SQL 注入防护（参数绑定）
- XSS 防护（前端 v-html 严格控制）
- CORS 默认配置（同源）
- CSRF Token（ThinkPHP 内置中间件）

---

## 版本说明

### 主版本号（X.0.0）
- 不兼容的 API 变更
- 数据库结构重大调整
- 协议变更

### 次版本号（0.X.0）
- 新增功能
- 向后兼容
- 新增数据库表

### 修订号（0.0.X）
- Bug 修复
- 性能优化
- 文档更新
