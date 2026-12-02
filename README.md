<div align="center">

# ✨ 九流 WP 助手

**一个插件，统一管理 WordPress 的视觉体验、内容智能与安全交付。**

八个功能域 · 统一后台 · 按需启用 · 安全更新

[![Release](https://img.shields.io/github/v/release/nljie1103/wp-assistant?style=for-the-badge&color=7356d8&label=Release)](https://github.com/nljie1103/wp-assistant/releases/latest)
[![Tests](https://img.shields.io/github/actions/workflow/status/nljie1103/wp-assistant/test.yml?branch=main&style=for-the-badge&label=CI)](https://github.com/nljie1103/wp-assistant/actions/workflows/test.yml)
[![Stars](https://img.shields.io/github/stars/nljie1103/wp-assistant?style=for-the-badge&logo=github&color=f4c542)](https://github.com/nljie1103/wp-assistant/stargazers)
[![GPL-2.0-or-later](https://img.shields.io/badge/License-GPL--2.0--or--later-0f766e?style=for-the-badge)](LICENSE)

[📥 下载最新版](https://github.com/nljie1103/wp-assistant/releases/latest) · [✨ 功能一览](#features) · [🚀 快速开始](#quick-start) · [🔐 安全部署](#paid-download-setup) · [🖼️ 实际界面](#screenshots) · [📖 使用文档](#documentation)

</div>

---

<a id="features"></a>

## 功能一览

| 功能 | 主要能力 |
|:---|:---|
| 🌸 页面美化 | 18 项页面特效、鼠标交互、内容保护及自定义配置 |
| 🛡️ 反调试 | 多信号检测、按需保护与安全自检 |
| 🔐 登录安全 | 自适应 Turnstile、人机验证、OAuth 返回地址保护 |
| 🔒 反采集防护 | 限制非授权 REST 读取，独立控制 RSS、oEmbed、XML-RPC |
| 🤖 AI 文章摘要 | 多服务商及模型、密钥管理、摘要缓存和样式 |
| 🌌 沉浸式预加载 | 12 种开屏、自定义 Logo、资源就绪及超时策略 |
| 🔗 媒体与链接 | 相对媒体地址、多域名适配、扫描修复、可选 Nginx 缓存 |
| 📦 下载页美化 | 六款经典布局、子比原生兼容皮肤、OpenList 私有交付 |

<a id="quick-start"></a>

## 快速开始

**环境要求：** WordPress 5.8+ · PHP 7.4+（CI 覆盖 7.4 / 8.3 / 8.4）。

1. 从 [最新 Release](https://github.com/nljie1103/wp-assistant/releases/latest) 下载 `jiuliu-wp-assistant-版本号.zip`，可使用同版本 SHA-256 文件验证。
2. 在 WordPress 后台进入 **插件 → 安装插件 → 上传插件**，上传并启用。若仍在使用旧独立插件，先确认迁移并停用重复模块。
3. 进入 **九流WP助手 → 助手总览**，按需开启模块并保存设置。
4. 通过「系统与更新」获取正式版本，更新前备份数据库与插件目录。

<a id="screenshots"></a>

## 界面预览

![九流 WP 助手统一控制台](docs/images/admin-dashboard.png)

<details>
<summary><strong>页面特效与管理界面</strong></summary>

![页面特效紧凑管理](docs/images/effects-compact.png)

![柔和波浪与纸艺灯笼](docs/images/effects-wave-lantern.png)

</details>

<details>
<summary><strong>沉浸式开屏效果</strong></summary>

| 排版揭幕 | 舞台帷幕 |
|:---:|:---:|
| ![排版揭幕](docs/images/preloader-editorial.png) | ![舞台帷幕](docs/images/preloader-aperture.png) |
| 极光光幕 | 极简聚焦 |
| ![极光光幕](docs/images/preloader-aurora.png) | ![极简聚焦](docs/images/preloader-minimal.png) |

</details>

截图来自独立测试站点，仅作界面参考；可在后台实时预览和调整实际效果。

<a id="paid-download-setup"></a>

## 安全与兼容

- **反采集：** 游客和普通会员的 WordPress 内容 REST 读取被限制；已认证且具有编辑权限的用户遵循 WordPress 原生权限。无法彻底阻止公开 HTML 抓取，普通会员依赖 REST 的前台功能可能受影响。
- **登录安全：** 默认关闭，启用需配置有效 Turnstile 密钥，不要求使用 Cloudflare CDN。
- **私有交付：** 付费授权依赖子比主题；OpenList 公网严格只开放指定图片目录，其余仅本机。宝塔自动部署需通过预检，其他 Nginx 环境仅提供规则生成。先验收真实已购下载，再启用公网封锁；另行检查 CDN 历史缓存、WebDAV 与证书续期。
- **反调试：** 浏览器侧限制不是数据保密机制，敏感内容需要服务端授权。
- **AI 与媒体：** API Key 不应出现在公开日志中；批量改写媒体前先扫描、预览与备份。

<a id="documentation"></a>

## 使用文档

| 分类 | 文档 |
|:---|:---|
| 登录安全 | [Turnstile 密钥获取与配置教程](docs/turnstile-keys-guide.md) · [智能验证](docs/login-security-adaptive.md) · [OAuth 配置](docs/oauth-turnstile-security.md) · [返回地址保护](docs/oauth-return-guard.md) |
| 内容防护 | [反采集与验收](docs/anti-scraping-integration.md) · [反调试安全边界](docs/anti-debug-security.md) · [登录兼容](docs/anti-debug-login-compat.md) |
| 资源交付 | [私有下载部署与回滚](docs/paid-download-security.md) · [安全设计](docs/private-download-design.md) · [子比兼容](docs/zibll-native-compat.md) · [客服配置](docs/download-support-configuration.md) |
| 媒体与开发 | [Nginx 静态缓存](docs/media-nginx-optional.md) · [后台设计规范](docs/admin-design-system.md) |

<a id="troubleshooting"></a>

## 故障排查

| 问题 | 优先检查 |
|:---|:---|
| 特效或开屏不显示 | 模块开关、移动端策略、减少动画设置、主题与 CDN 缓存 |
| AI 连接失败 | 服务商、模型、密钥、服务器网络与额度 |
| 文章编辑异常 | REST 认证、用户编辑权限以及独立 CDN/Nginx 拦截规则 |
| 下载页或私有交付异常 | 子比授权、模板模式、内部代理与 OpenList 公网规则 |
| 在线更新失败 | GitHub 连接、ZIP 与 SHA-256、磁盘空间、文件权限 |

## 开发与维护

```text
wp-assistant/
├── jiuliu-wp-assistant.php  # 唯一插件入口
├── includes/               # 功能注册、后台、更新
├── features/               # 八个功能域与私有交付
├── assets/                 # 运行时资源与后台构建产物
├── src/                    # Vue 后台源码
├── ops/                    # Nginx 安全部署助手
├── docs/                   # 使用教程与界面截图
├── tests/                  # 自动化与集成测试
└── tools/                  # 构建、质量与版本检查
```

开发环境需 PHP、PHPUnit 9、Node.js 22 和 Python 3。

```bash
npm ci --ignore-scripts
npm run build
bash tools/check.sh
```

全部功能使用统一主版本，版本号满十进一。根目录仅保留当前版本的发布说明，完整历史见 [CHANGELOG](CHANGELOG.md) 与 [Releases](https://github.com/nljie1103/wp-assistant/releases)。真实 WordPress 集成测试请在独立测试站执行，不在生产站运行测试数据脚本。

---

<div align="center">

[问题反馈](https://github.com/nljie1103/wp-assistant/issues) · [更新历史](CHANGELOG.md) · [GPL-2.0-or-later](LICENSE)

**Made with ❤️ by 九流**

</div>
