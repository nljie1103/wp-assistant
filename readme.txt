=== 九流WP助手 ===
Contributors: nljie1103
Tags: wordpress, anti-debug, devtools protection, ai summary, media urls, effects, preloader
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 3.2.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

一个插件，统一管理 WordPress 的视觉体验、内容智能与安全交付。

== Description ==

九流WP助手内置八个功能域，统一后台与更新流程，按需启用：

* 页面美化：页面特效、鼠标交互、内容保护。
* 反调试：多信号检测、按需保护与安全自检。
* 登录安全：自适应 Turnstile 与 OAuth 返回地址保护。
* 反采集：限制游客及普通会员的内容 REST 读取，保留编辑权限；独立控制 RSS、oEmbed、XML-RPC。
* AI 文章摘要：多服务商、模型、密钥管理、缓存与样式。
* 沉浸式预加载：12 种开屏、Logo、资源就绪与超时策略。
* 媒体与链接：相对地址、多域名适配、扫描修复及可选 Nginx 缓存。
* 下载页美化：六款经典布局、子比原生皮肤及 OpenList 私有交付。

付费交付依赖子比主题和正确的 Nginx 配置；反采集无法彻底阻止公开 HTML 抓取。更新沿用原配置，更新前请备份数据库和插件目录。

== Installation ==

1. 确认旧独立模块的迁移并停用重复插件。
2. 从 GitHub Releases 下载正式 ZIP，在 WordPress 后台上传并启用。
3. 进入「九流WP助手 → 助手总览」，按需启用与配置功能。
4. 使用「系统与更新」获取正式版本。

使用教程：https://github.com/nljie1103/wp-assistant#documentation
完整变更历史：https://github.com/nljie1103/wp-assistant/blob/main/CHANGELOG.md
正式发布：https://github.com/nljie1103/wp-assistant/releases

== Changelog ==

= 3.2.5 =
* 精简仓库历史发布说明及重复文档，清理媒体模块中无仓库调用的旧代码，增加仓库整洁度检查。

= 3.2.4 =
* 修复反采集对编辑人员的 REST 误拦截，保留游客与普通会员防护。

更早版本见 CHANGELOG.md 和 GitHub Releases。
