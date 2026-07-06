# 演示指南

> 如何为 SCRM V2 Open 制作演示材料（截图、录屏、GIF）

## 一、为什么要做演示

开源版的核心价值是「转化」：
- README 截图 → 提升 Star / Fork
- 在线 Demo → 提升试用转化
- 录屏视频 → 提升 Pro 版销售

**没有演示 = 没人用 = 没有转化。**

## 二、3 分钟录屏脚本

### 镜头 1：登录页（0:00 - 0:15）
- 打开 `http://localhost:8080`
- 展示登录页：标题、渐变背景、提示信息
- 输入 `admin / admin123`，点击登录
- 重点展示：「默认账号提示」+「升级提示」

**录屏命令**（Windows）：
```powershell
# 使用 ffmpeg
ffmpeg -f gdigrab -framerate 30 -i desktop -t 00:00:15 login.mp4
```

### 镜头 2：工作台（0:15 - 0:50）
- 登录后进入工作台
- 展示 4 个核心指标卡
- 展示「升级提示横幅」
- 展示 3 个图表：7日趋势、来源分布、标签分布
- **关键**：滚到页面下半部分，展示活码排行 + 标签分布

### 镜头 3：客户管理（0:50 - 1:30）
- 菜单 → 客户管理
- 展示列表：姓名、手机、标签（彩色）、来源、时间
- 点击「新增客户」按钮，弹出表单
- 填写测试数据，保存
- 搜索「张」测试筛选
- 删除一个客户（弹窗确认）

### 镜头 4：标签管理（1:30 - 1:50）
- 菜单 → 标签管理
- 展示 5 个标签（彩色块）
- 新增一个标签，选择颜色，保存

### 镜头 5：渠道活码（1:50 - 2:20）
- 菜单 → 渠道活码
- 展示 3 个活码：抖音、小红书、朋友圈
- 显示扫码数 / 客户数
- 点击「复制 code」按钮
- 新建一个活码，绑定欢迎语，保存

### 镜头 6：欢迎语（2:20 - 2:45）
- 菜单 → 欢迎语
- 展示 2 条欢迎语
- 新增一条，设置优先级 10，保存
- 切换启用/禁用状态

### 镜头 7：升级引导（2:45 - 3:00）
- 回到工作台
- 重点展示升级横幅
- 点击「立即升级」按钮（跳转官网）

## 三、关键页面截图清单

需要在 GitHub README 引用的截图（10 张）：

| # | 页面 | 文件名 | 重点 |
|---|------|--------|------|
| 1 | 登录页 | `01-login.png` | 渐变背景 + 升级提示 |
| 2 | 工作台 | `02-dashboard.png` | 4 指标 + 3 图表 |
| 3 | 客户列表 | `03-customer-list.png` | 表格 + 标签 + 操作 |
| 4 | 客户编辑 | `04-customer-edit.png` | 表单 + 多选标签 |
| 5 | 标签管理 | `05-tag.png` | 彩色块 |
| 6 | 渠道活码 | `06-channel.png` | 列表 + 复制 |
| 7 | 欢迎语 | `07-welcome.png` | 列表 + 优先级 |
| 8 | 升级提示 | `08-upgrade-banner.png` | 工作台顶部 |
| 9 | 移动端适配 | `09-mobile.png` | 手机端工作台 |
| 10 | 移动端列表 | `10-mobile-list.png` | 手机端客户 |

## 四、截图工具

### Windows 推荐

#### 方案 1：Chrome 截图（推荐）
```
1. F12 打开开发者工具
2. Ctrl+Shift+P → 输入 "screenshot"
3. 选择 "Capture full size screenshot"（整页截图）
4. 自动下载 PNG
```

#### 方案 2：Windows 自带
- `Win + Shift + S`：区域截图
- 缺点：只能截当前屏

#### 方案 3：Snipaste（推荐）
- 免费、强大、支持贴图
- 官网：https://www.snipaste.com

### 浏览器响应式测试

```
# Chrome F12
1. 点击设备图标（或 Ctrl+Shift+M）
2. 选择 iPhone 14 Pro
3. 截屏
```

## 五、GIF 制作（GitHub README 配图）

GitHub README 自动播放 GIF，单文件 ≤ 10MB。

### 推荐工具

| 工具 | 系统 | 价格 |
|------|------|------|
| **ScreenToGif** | Windows | 免费 |
| LICEcap | Win/Mac | 免费 |
| Gifox | Mac | 付费 |
| ffmpeg | 全平台 | 免费 |

### ScreenToGif 操作步骤
```
1. 下载安装：https://www.screentogif.com
2. 打开 → 选择录制区域
3. 点击录制 → 操作软件 → 点击停止
4. 编辑（删除冗余帧）→ 保存为 GIF
5. 建议尺寸：800x600 或 1200x800
```

### ffmpeg 命令（高级）
```bash
# 录制
ffmpeg -f gdigrab -framerate 30 -i desktop -t 00:00:30 screen.mp4

# 转 GIF（缩小 + 压缩）
ffmpeg -i screen.mp4 -vf "fps=15,scale=800:-1:flags=lanczos" -c:v gif demo.gif
```

## 六、截图素材拍摄建议

### 6.1 数据准备

让截图更好看，提前准备：
- ✅ 10+ 客户（不同来源、不同标签）
- ✅ 5+ 标签（不同颜色）
- ✅ 3+ 活码（不同来源）
- ✅ 2+ 欢迎语
- ✅ 7 日趋势有数据

数据已经在 [install.sql](../sql/install.sql) seed 中准备好。

### 6.2 浏览器设置
- 缩放：100%
- 主题：浅色（Element Plus 默认）
- 窗口：1440x900（GitHub README 主流尺寸）
- 隐藏扩展（避免弹出通知干扰）

### 6.3 美化技巧
- 鼠标移到操作位置（不要悬停在菜单上）
- 等待动画完成再截图
- 关闭「提交中」「加载中」状态
- 避免个人数据（替换测试数据）

## 七、交付物清单

发到 GitHub 时确保以下文件齐全：

```
assets/
├── logo.svg             # 200x200 主 logo
├── favicon.svg          # 32x32 浏览器图标
├── banner.svg           # 1200x300 README 顶部 banner
└── screenshots/
    ├── 01-login.png
    ├── 02-dashboard.png
    ├── 03-customer-list.png
    ├── 04-customer-edit.png
    ├── 05-tag.png
    ├── 06-channel.png
    ├── 07-welcome.png
    └── 08-upgrade-banner.png

demo/
├── demo.gif             # 3 分钟主演示 GIF（≤5MB）
└── demo.mp4             # 3 分钟主演示视频
```

## 八、嵌入 README

在 README.md 替换：
```markdown
<p align="center">
  <img src="assets/banner.svg" alt="SCRM V2 Open" />
</p>

## ✨ 演示

![Dashboard](assets/screenshots/02-dashboard.png)

![Demo GIF](demo/demo.gif)
```

## 九、发布到掘金/CSDN/知乎

文章模板（500-800 字）：

```markdown
# 我把 SCRM 系统的核心模块做成了开源版（Vue3 + ThinkPHP8）

最近把工作用的 SCRM 系统的 5 个核心模块抽出来做成了开源版，
约 1500 行代码，5 分钟可启动，分享给需要的朋友。

## 为什么做这个

完整版有 60+ 张表、30+ 模块，5 万行代码，对学习者来说太重。
开源版只保留「最小可用骨架」：客户、标签、活码、欢迎语、看板。

## 技术栈

- ThinkPHP 8 + PHP 8.1
- Vue 3 + Vite + TypeScript
- Element Plus
- MySQL 8.0
- JWT 鉴权

## 5 分钟启动

[附 docker-compose up -d 命令]

## 代码特点

- 中文方法名 + 中文注释（降低二开门槛）
- Controller → Service → Model 分层
- 统一响应格式
- 软删除
- 完整 SQL seed

## 完整版 vs 开源版

完整版有 SOP 自动化、AI 接待、群运营、企微对接等 30+ 模块，
适合外包公司做项目交付。

如果只是想学习或评估，开源版就够了。

## 链接

- GitHub：https://github.com/3mw/scrm-v2-open
- 完整版：https://scrm.3mw.com.cn
```

## 十、获取帮助

- 🐛 [GitHub Issues](https://github.com/3mw/scrm-v2-open/issues)
- 💬 微信：zmildo
- 📧 邮件：sales@3mw.com.cn
