# 贡献指南

感谢你考虑为 SCRM V2 Open 做出贡献！

## 一、行为准则

- 友善、尊重他人
- 接受建设性意见
- 关注社区利益
- 保持专业

## 二、如何贡献

### 2.1 报告 Bug

在 [Issues](https://github.com/3mw/scrm-v2-open/issues/new) 中提交，包含：
- 清晰的标题
- 复现步骤
- 期望行为
- 实际行为
- 截图（如适用）
- 环境信息（OS、PHP 版本、MySQL 版本等）

### 2.2 提议新功能

在 [Discussions](https://github.com/3mw/scrm-v2-open/discussions) 中发起讨论，说明：
- 解决的问题
- 建议的方案
- 替代方案
- 影响范围

### 2.3 提交代码

1. Fork 仓库
2. 创建分支：`git checkout -b feature/your-feature`
3. 编写代码 + 测试
4. 运行测试确保通过
5. 提交：`git commit -m "feat: add xxx"`
6. 推送：`git push origin feature/your-feature`
7. 创建 Pull Request

## 三、开发规范

### 3.1 PHP 规范

- 遵循 PSR-12
- 类名大驼峰：`CustomerService`
- 方法名小驼峰：`getCustomerList`
- 变量名小驼峰：`$customerList`
- 常量大写下划线：`MAX_RETRY_COUNT`
- 每个方法必须有 PHPDoc 注释
- 关键逻辑必须有行内注释

### 3.2 TypeScript 规范

- 使用 ESLint + Prettier
- 组件名大驼峰：`CustomerList.vue`
- 变量名小驼峰：`customerList`
- 类型定义放在 `types/` 目录
- Props 必须有类型定义

### 3.3 提交规范

遵循 [Conventional Commits](https://www.conventionalcommits.org/)：

```
feat: 新增客户跟进模块
fix: 修复客户列表分页错误
docs: 更新部署文档
style: 格式化代码
refactor: 重构 CustomerService
test: 补充单元测试
chore: 更新依赖
```

## 四、Pull Request 流程

1. 提交 PR 前确保：
   - 代码无 lint 错误
   - 所有测试通过
   - 新功能有单元测试
   - 文档已更新

2. PR 描述模板：
   ```markdown
   ## 改动类型
   - [ ] Bug 修复
   - [ ] 新功能
   - [ ] 重构
   - [ ] 文档

   ## 改动内容
   简述本次改动

   ## 测试
   如何测试本次改动

   ## 截图
   如有 UI 改动请附图

   ## 关联 Issue
   Closes #xxx
   ```

3. 等待 review：通常 7 个工作日内回复

## 五、发布周期

- 主版本：不定期（重大功能）
- 次版本：每月（小幅功能）
- 修订版本：每周（Bug 修复）

## 六、许可证

贡献的代码将采用 [AGPL-3.0](../LICENSE) 协议。
