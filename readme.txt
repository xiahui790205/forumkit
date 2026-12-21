=== ForumKit - WordPress 论坛 ===
Contributors: forumkit
Tags: forum, community, bbpress, discussion, 论坛, 社区
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

为 WordPress 添加一套完整的中文社区论坛：版块、主题、回复、点赞、关注通知、搜索与后台审核。

== Description ==

ForumKit 是一套自包含的 WordPress 论坛插件，不需要外部数据库服务或第三方 SaaS。

核心功能：

* **版块管理** — 后台可视化增删改，支持 emoji 图标、描述、排序
* **主题与回复** — 无限层级版块、置顶、锁定、编辑、删除
* **会员体系** — 复用 WordPress 用户系统，零额外配置
* **点赞** — 单击点赞，无刷新即时更新
* **关注与通知** — 关注主题后收到站内通知与邮件提醒
* **全站搜索** — 同时检索主题标题、正文与帖子内容
* **后台审核** — 主题管理、置顶/锁定/移动版块、批量清理
* **一键重置** — 后台可清空全部内容，或完全重置还原到初始状态（重建默认版块 + 恢复默认设置）
* **响应式设计** — 移动端友好，自动适配深色模式
* **零外部依赖** — 不连数据库服务，不加载第三方脚本

== Installation ==

1. 在 WordPress 后台进入「插件 → 安装插件 → 上传插件」。
2. 选择 `forumkit.zip` 上传，点击「现在安装」。
3. 安装完成后点击「启用插件」。插件会自动建表并创建 4 个默认版块。
4. 进入「设置 → 固定链接」，点击「保存更改」以启用伪静态 URL（可选但推荐）。
5. 访问 `https://你的域名/forum/` 查看论坛。

== Frequently Asked Questions ==

= 如何把论坛恢复成刚安装的样子？ =

进入「论坛 → 重置论坛」，选择「完全重置」。会清空全部论坛数据、重建默认版块、写入欢迎主题，并把所有设置恢复默认值。不用卸载重装。

= 重置会删掉用户吗？ =

不会。只影响论坛数据（版块、主题、回复、点赞、关注、通知），WordPress 用户账号不受影响。

= 论坛地址能改吗？ =

可以，在「论坛 → 设置 → URL 前缀」中修改，保存后会自动刷新伪静态规则。

= 如何自定义界面样式？ =

主题目录下创建 `forumkit/forum-page.php`，复制插件 `templates/forum-page.php` 即可完全接管论坛页面渲染。
CSS 覆盖建议使用 `.fk-` 前缀的类名，或直接覆盖插件的 `assets/css/forumkit.css`。

= 数据存在哪里？ =

全部保存在当前 WordPress 数据库的 `wp_fk_*` 系列表中，不依赖任何外部服务。

= 卸载会删除数据吗？ =

在「插件」列表点击「删除」时会触发 uninstall.php，删除所有论坛数据表。如需保留数据，请先停用而非删除。

== Changelog ==

= 1.0.0 =
* 初始版本。
