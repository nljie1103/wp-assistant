<div align="center">

# ✨ 九流 WP 助手

**让 WordPress 的美化、安全与资源管理，回归一个插件。**

面向个人博客、内容站点与子比主题站长，
将视觉体验、内容智能、访问防护与资源交付集中在统一后台。

[![Release](https://img.shields.io/github/v/release/nljie1103/wp-assistant?style=for-the-badge&color=7356d8&label=Release)](https://github.com/nljie1103/wp-assistant/releases/latest)
[![CI](https://img.shields.io/github/actions/workflow/status/nljie1103/wp-assistant/test.yml?branch=main&style=for-the-badge&label=CI)](https://github.com/nljie1103/wp-assistant/actions/workflows/test.yml)
[![Stars](https://img.shields.io/github/stars/nljie1103/wp-assistant?style=for-the-badge&logo=github&color=f4c542)](https://github.com/nljie1103/wp-assistant/stargazers)
[![License](https://img.shields.io/badge/License-GPL--2.0--or--later-0f766e?style=for-the-badge)](LICENSE)

[快速开始](#quick-start) · [使用文档](#documentation) · [项目结构](#architecture) · [更新记录](CHANGELOG.md)

**八大功能域 · 按需启用 · 统一管理 · 持续维护**

</div>

---

## 📖 项目概述

九流 WP 助手不是多个独立插件的简单打包，而是通过同一个 WordPress 插件入口、功能注册表、后台工作台和更新器，统一管理各项能力。

站长可以只启用需要的模块，无需为每一项特效、安全策略或资源管理能力分别安装插件。已有模块设置在正常升级中继续沿用。

---

<a id="features"></a>

## ✨ 功能特性

### 🎨 视觉与内容

| 功能 | 说明 |
|:---|:---|
| 🌸 **页面美化** | 18 项页面特效、鼠标交互、内容保护与复制版权；按需配置 |
| 🌌 **沉浸式预加载** | 12 种开屏效果、自定义 Logo、实时预览及资源就绪策略 |
| 🤖 **AI 文章摘要** | 多服务商与模型、密钥管理、文章摘要缓存及外观配置 |

### 🛡️ 安全与防护

| 功能 | 说明 |
|:---|:---|
| 🔐 **登录安全** | Cloudflare Turnstile 自适应验证、原生登录保护与 OAuth 返回地址校验 |
| 🛡️ **反调试** | 多信号检测、分级防护、登录兼容与安全自检 |
| 🔒 **反采集** | 限制非授权 REST 内容读取，独立控制 RSS、oEmbed、XML-RPC；保留编辑人员原生权限 |

### 📦 媒体与资源

| 功能 | 说明 |
|:---|:---|
| 🔗 **媒体与链接** | 相对媒体地址、多域名适配、扫描修复及可选 Nginx 静态缓存 |
| 📥 **下载页美化** | 六款经典布局、子比原生兼容皮肤、客服配置与 OpenList 私有交付 |

---

## 💻 系统要求

| 项目 | 要求 |
|:---|:---|
| **WordPress** | 5.8 或更高版本（插件声明最低版本） |
| **PHP** | 7.4 或更高版本；CI 覆盖 7.4、8.3、8.4 |
| **主题** | 通用模块不要求子比；下载页与付费授权集成依赖子比主题 |
| **可选服务** | AI 服务商、Cloudflare Turnstile、OpenList / Nginx，按需配置 |
| **源码构建** | Node.js 22、npm；使用正式 ZIP 无需构建 |

---

<a id="quick-start"></a>

## 🚀 快速开始

> **安装与升级前：** 请备份 WordPress 数据库、插件目录和重要站点配置。由旧独立模块迁移时，应先核对原设置并停用重复插件。安装普通插件不会自动修改服务器 Nginx 配置。

### 📥 下载与安装

**[下载最新正式版 → GitHub Releases](https://github.com/nljie1103/wp-assistant/releases/latest)**

1. 下载 `jiuliu-wp-assistant-版本号.zip`，可通过同版本 SHA-256 文件核对完整性。
2. 进入 WordPress 后台 **插件 → 安装插件 → 上传插件**，选择 ZIP 安装并启用。
3. 打开 **九流WP助手 → 助手总览**，按需启用模块。
4. 保存对应设置，并分别使用管理员和普通访客身份确认功能。

### ⚙️ 首次配置

| 模块 | 配置要点 |
|:---|:---|
| AI 摘要 | 选择服务商和模型、填写 API Key、测试连接；不要公开密钥 |
| 登录安全 | 创建 Turnstile Widget，配置 Site Key 与 Secret Key |
| 反采集 | 按需启用主开关与各项限制，检查普通会员使用的前台 REST 功能 |
| 媒体与链接 | 明确源站、允许域名与转换范围；批量修复前先预览 |
| 私有交付 | 核对购买授权、OpenList 目录及回环端口，按部署教程执行 |

---

<a id="paid-download-setup"></a>

## 🔒 安全与部署边界

- **反采集不是绝对防复制。** 已公开 HTML 仍可能被抓取；游客与普通会员的 REST 读取受限，具有编辑权限的已认证用户仍须通过 WordPress 原生权限检查。
- **反调试不是服务端授权。** 无法可靠禁止浏览器开发者工具或截图；敏感内容需要在服务端验证访问资格。
- **私有下载须实际部署。** OpenList 严格模式按配置路径仅开放指定图片目录的 GET/HEAD，而非检查文件类型；不要将私有文件放入公开目录。
- **Nginx 安全操作须备份。** 自动安装仅支持通过预检的宝塔 Nginx；其他 Nginx 可只读生成规则。先验收真实已购下载，再启用公网封锁，并核对所有公开入口、CDN 历史缓存、WebDAV 和证书续期。
- **API 密钥须妥善保管。** 不要在公开日志、截图或 Issue 中披露凭据；已取得管理员权限的人员可能访问已保存密钥。

完整步骤见 [私有交付部署、验收与回滚](docs/paid-download-security.md)。

---

## 💾 数据存储与保留

插件依赖现有 WordPress 数据库，不需要为自身额外创建数据库服务。

| 数据类型 | 存储位置 | 用途与保留方式 |
|:---|:---|:---|
| 模块设置 | WordPress Options，如 `xjpe_options`、`jlwa_anti_scraping_options` | 保存功能开关与配置，正常升级沿用 |
| AI 服务商配置 | `wpaias_settings` | 保存服务商、模型及密钥设置 |
| 文章摘要 | 文章元数据，如 `_wpaias_summary_text` | 摘要缓存，可重新生成 |
| 媒体管理 | `jiuliu_relative_media_urls_options`、`jiuliu_relative_media_urls_logs` | 媒体规则及扫描操作记录 |
| 下载交付 | `jlwa_download_page_options` | 布局与交付配置；实际订单由子比管理 |

> **备份范围：** 数据库、`wp-content` 与单独部署的 Nginx/OpenList 配置。插件卸载默认保留业务设置，仅清理指定更新状态与临时缓存；不要将卸载视为业务数据清除或服务器规则回滚。

---

<a id="documentation"></a>

## 📘 使用文档

| 分类 | 指南 |
|:---|:---|
| **登录与身份** | [Turnstile 密钥获取与配置教程](docs/turnstile-keys-guide.md) · [智能验证](docs/login-security-adaptive.md) · [OAuth 配置](docs/oauth-turnstile-security.md) · [返回地址保护](docs/oauth-return-guard.md) |
| **内容防护** | [反采集与验收](docs/anti-scraping-integration.md) · [反调试安全边界](docs/anti-debug-security.md) · [登录兼容](docs/anti-debug-login-compat.md) |
| **资源交付** | [私有下载部署](docs/paid-download-security.md) · [安全设计](docs/private-download-design.md) · [子比兼容](docs/zibll-native-compat.md) · [客服配置](docs/download-support-configuration.md) |
| **媒体与开发** | [Nginx 静态缓存](docs/media-nginx-optional.md) · [后台设计规范](docs/admin-design-system.md) |

---

<a id="architecture"></a>

## 🏗️ 工程架构

### 🛠️ 技术栈

| 层级 | 技术 | 用途 |
|:---|:---|:---|
| **业务核心** | PHP · WordPress Hooks / Options | 功能注册、权限、设置与更新 |
| **管理后台** | Vue 3 · TypeScript · Reka UI · Lucide | 统一导航、控制台与交互组件 |
| **前台表现** | JavaScript · CSS · SVG | 页面特效、开屏及模板增强 |
| **构建与部署** | Vite · Python 3 · Nginx | 后台资源构建及可选安全部署 |
| **质量保障** | PHPUnit · Node.js · Python · GitHub Actions | 回归、版本检查与正式发布 |

### 📁 项目结构

```text
wp-assistant/
├── jiuliu-wp-assistant.php  # 唯一插件入口
├── includes/               # 核心、功能注册与更新
├── features/               # 八个功能域
├── assets/                 # 运行时资源
├── src/                    # Vue 后台源码
├── ops/                    # Nginx 部署助手
├── docs/                   # 使用与部署文档
├── tests/                  # 回归与集成测试
└── tools/                  # 开发与质量检查
```

---

## 🧪 构建与测试

在仓库根目录运行以下命令（需 Node.js 22、npm、PHP、PHPUnit 9 和 Python 3）：

```bash
npm ci --ignore-scripts
npm run build
bash tools/check.sh
```

后台构建产物位于 `assets/vue/`。自动化检查覆盖 PHP/JS 语法、权限、媒体转换、私有交付、界面交互及版本一致性。

真实 WordPress 集成测试位于 `tests/integration/`，须使用独立测试站点，**不要直接在生产站执行测试脚本**。

---

## 🔁 更新与反馈

更新入口：**九流WP助手 → 系统与更新**。更新器检查正式 Release、安装包 SHA-256 与版本，执行备份及失败回滚流程。自动回滚不能替代站点备份；更新后应验证后台编辑、登录及实际下载业务。

[完整变更记录](CHANGELOG.md) · [正式发布历史](https://github.com/nljie1103/wp-assistant/releases) · [问题反馈](https://github.com/nljie1103/wp-assistant/issues)

提交问题时，请提供插件版本、WordPress/PHP 环境及复现步骤，并移除密钥、账号和私人日志。

---

## 📄 许可证

本项目采用 [GNU GPL v2 或更高版本](LICENSE)，以仓库授权文件和插件元数据为准。

---

<div align="center">

**Made with ❤️ by [九流](https://github.com/nljie1103)**

*让站点更好用，也让维护更简单。*

如果这个项目对你有帮助，欢迎点亮 ⭐ **Star**。

<sub>README 设计遵循 <a href="https://github.com/nljie1103/jiuliu-readme-style">Jiuliu README Style</a>。</sub>

</div>
