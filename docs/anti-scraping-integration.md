# 反采集防护（九流 WP 助手内置模块）

本功能属于九流 WP 助手本体，通过 **九流WP助手 → 反采集防护** 管理，不需要另装 MU 插件。首次安装默认关闭；升级沿用原有设置。

## 防护范围

启用主开关后，下列规则可以独立开启或关闭：

1. **限制非授权用户读取 WordPress 内容 REST 接口**：拦截 `GET/HEAD /wp-json/wp/v2` 及其子路径（WordPress 解析后的 `/wp/v2/*` 路由），包括文章、页面、自定义文章类型、媒体、分类、标签、评论、用户、搜索等。`/?rest_route=/wp/v2/posts` 走相同的路由，亦被封锁。**游客及无编辑权限的登录用户仍返回 403；仅已认证且具备 edit_posts、edit_pages 或 manage_options 权限的用户豁免此规则**。继续由 WordPress 原生端点进行权限检查，普通登录状态、角色名称或请求头不能作为放行依据。仅拦截读取方法，不改变 `POST/PUT/PATCH/DELETE` 路由。
2. **RSS / Atom / RDF**：拒绝 WordPress Feed 的页面响应，包括评论、分类 Feed。
3. **oEmbed**：拒绝标准 `GET /oembed/1.0/embed` REST 端点和页面嵌入；不会封锁 oEmbed 内部代理及其他非内容类 REST 端点。
4. **XML-RPC**：WordPress 处理层拦截 `XMLRPC_REQUEST`，同时禁用认证及所有 XML-RPC 方法；既有 Nginx XML-RPC 403 可继续保留。

所有设置以 `jlwa_anti_scraping_options` 保存，关闭主开关即可立即恢复上述 WordPress 输出。保存需 `manage_options` 与 WordPress nonce。v3.2.4 移除旧的严格模式确认，保留所有已保存开关。

## 必须知晓的兼容性影响

- 区块编辑器、媒体库与分类标签选择对有编辑权限且通过 REST 认证的用户按 WordPress 原生规则工作；普通会员的前台搜索或其他依赖受限 API 的功能仍可能受影响。REST Cookie 认证必须具有有效 nonce；Application Password 等 WordPress 支持的有效认证也遵守同一权限规则。
- 若特定前台功能依赖公开 REST 读取，可取消勾选 **限制非授权用户读取 WordPress 内容 REST 接口**，保留 RSS、oEmbed、XML-RPC 项。独立 Nginx 或 Cloudflare 规则若阻止全部 REST 请求，也需要另行检查。
- 某些缓存插件或 Cloudflare CDN 可能已缓存 REST、RSS 的旧版 200 响应；启用后应清理相关路径缓存，并检查公开响应是否仍能从缓存获得。
- 对网页 HTML 的真实浏览器抓取、截图和手工复制，无法在允许公众阅读文章的条件下彻底阻止。现有 Cloudflare Bot Fight Mode、规则限速、主题反调试可以增加批量采集成本，但不是不可绕过的 DRM。
- WordPress 常规 sitemap 不在本模块的关闭范围内，以便继续被搜索引擎索引。第三方主题、插件自定义的导出接口需单独审计。

## 测试和验收

1. 默认关闭时，访问 `/wp-json/wp/v2/posts?per_page=1` 仍按旧行为响应。
2. 启用主开关及 REST 后，匿名或无编辑权限的登录用户访问`GET /wp-json/wp/v2/posts`、`HEAD /wp-json/wp/v2/posts` 和 `GET /?rest_route=/wp/v2/posts` 都应返回 403，错误码 `jlwa_anti_scraping_blocked`。以具备编辑权限的真实登录用户携带有效 REST nonce 验证原生读取、草稿、自动保存、发布及媒体选择；无效 nonce、普通会员不得绕过，作者仍无权编辑他人文章或读取管理员专用配置。
3. `/wp-json/jlwc/v1/run`、WordPress 其他命名空间和各类写入方法不应被本模块一刀切阻止；真正权限仍由原处理程序判断。
4. 启用 RSS 后，`/feed/` 和文章 `/feed/` 返回 403；启用 oEmbed 后，相关嵌入路由返回 403。
5. 测试区块编辑器、经典编辑器、子比主题支付/登录/评论及站点缓存。发现问题可直接关闭反采集主开关，无需删除插件。
6. **不要单凭 REST 返回 403 就认定 HTML 已不可采集。**

## 更新流程

这是内置模块。变更需要通过 WP 助手本体版本发布，不单独增加插件下载或外部运行依赖。首次安装默认关闭；已有站点升级保留开关，并自动使用新的权限策略。
