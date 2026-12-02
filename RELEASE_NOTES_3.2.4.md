<!-- release-title: 反采集权限兼容与文章发布修复 -->

- 修复旧版对所有用户一律封锁 WordPress REST 内容读取导致区块编辑器无法正常工作的问题。仅已认证且具备 edit_posts、edit_pages 或 manage_options 权限的用户豁免该读取限制，仍保留 WordPress 原生端点权限检查。
- 游客和普通注册会员仍被拒绝读取 GET/HEAD /wp/v2/*，包括 rest_route 查询别名；RSS、oEmbed、XML-RPC 独立设置不变。
- 移除旧版严格模式确认，修正后台描述、帮助文档和权限回归测试，升级沿用原有设置。公共 HTML 抓取、第三方接口与独立 CDN/Nginx 拦截不属于本修复范围。
