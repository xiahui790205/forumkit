/* ================= ForumKit 官网多语言 ================= */
(function (global) {
  'use strict';

  var META = {
    'zh-Hant': {
      label: '繁中',
      htmlLang: 'zh-Hant',
      title: 'ForumKit — 為 WordPress 打造的輕量社群論壇',
      description: 'ForumKit 是一套自包含的 WordPress 論壇外掛：版塊、主題、嵌套回覆、按讚、關注通知、全站搜尋、內容審核與後台管理面板，開箱即用無需外部服務。'
    },
    'zh-Hans': {
      label: '简中',
      htmlLang: 'zh-CN',
      title: 'ForumKit — 为 WordPress 打造的轻量社区论坛',
      description: 'ForumKit 是一套自包含的 WordPress 论坛插件：版块、主题、嵌套回复、点赞、关注通知、全站搜索、内容审核与后台管理面板，开箱即用无需外部服务。'
    },
    'en': {
      label: 'EN',
      htmlLang: 'en',
      title: 'ForumKit — A Lightweight Community Forum for WordPress',
      description: 'ForumKit is a self-contained WordPress forum plugin with boards, topics, nested replies, likes, follow notifications, site-wide search, moderation and an admin panel. No external services required.'
    }
  };

  var DICT = {
    'zh-Hant': {
      'nav.features': '功能', 'nav.showcase': '介面', 'nav.install': '安裝', 'nav.faq': '常見問題',
      'nav.download': '下載外掛', 'nav.quickstart': '快速開始', 'nav.menu': '開啟選單',
      'hero.badge': '🚀 版本 1.0.0 · 現已發布',
      'hero.title': '給你的 WordPress<br>加一個<span class="grad">真正的論壇</span>',
      'hero.sub': '版塊、主題、嵌套回覆、按讚、關注通知、全站搜尋、內容審核與後台管理面板。自包含設計，不依賴任何外部服務，上傳即用。',
      'hero.download': '⬇️ 免費下載', 'hero.guide': '📖 查看部署指南',
      'hero.meta1': '✅ GPL-2.0 開源', 'hero.meta2': '✅ 無需外部資料庫', 'hero.meta3': '✅ 支援 PHP 7.4+',
      'mock.forumName': '社群論壇', 'mock.boards': '版塊', 'mock.members': '會員', 'mock.newTopic': '發新帖',
      'mock.welcome': '歡迎來到我們的社群，一起交流分享', 'mock.welcomeFull': '歡迎來到我們的社群論壇，與大家交流分享。',
      'mock.topics': '主題', 'mock.posts': '帖子',
      'mock.b1title': '綜合討論', 'mock.b1desc': '日常閒聊、分享心得、結交朋友的地方',
      'mock.b2title': '技術與開發', 'mock.b2desc': '程式、工具、維運與經驗交流',
      'mock.b3title': '求助問答', 'mock.b3desc': '遇到問題？在這裡提問，大家一起想辦法',
      'mock.b4title': '資源分享', 'mock.b4desc': '優質教程、工具與素材分享',
      'mock.b1latest': '最新：歡迎來到社群論壇！', 'mock.b2latest': '最新：如何用 WordPress 搭建論壇',
      'mock.b3latest': '最新：固定連結 404 怎麼解決？', 'mock.b4latest': '最新：分享幾個實用開發工具',
      'mock.like': '按讚 +1', 'mock.notify': '收到新回覆',
      'mock.crumb': '論壇首頁 / 綜合討論 / 歡迎來到社群論壇！',
      'mock.topicTitle': '分享幾個實用的 WordPress 開發技巧',
      'mock.views': '瀏覽 328', 'mock.replies': '回覆 12', 'mock.mod': '版主', 'mock.op': '樓主',
      'mock.daysAgo': '2 天前',
      'mock.postBody': '<strong>第一點</strong>：使用獨立資料表，不要讓帖子表膨脹。',
      'mock.quote': '引用一段話', 'mock.li1': '清單項一', 'mock.li2': '清單項二',
      'mock.replyTitle': '發表回覆', 'mock.replyPlaceholder': '寫下你的回覆…支援基礎 Markdown 語法', 'mock.send': '發布回覆',
      'mock.adminTitle': '論壇概覽', 'mock.wpAdmin': 'WordPress 後台',
      'mock.totalTopics': '主題總數', 'mock.totalPosts': '帖子總數', 'mock.totalMembers': '註冊會員', 'mock.totalBoards': '版塊數量',
      'mock.thTitle': '標題', 'mock.thBoard': '版塊', 'mock.thAuthor': '作者', 'mock.thReplies': '回覆',
      'mock.row2title': '固定連結 404 怎麼解決？', 'mock.row3title': '資源分享：好用的開發工具合集',
      'stats.s1': '獨立資料表', 'stats.s2': '偽靜態路由', 'stats.s3': '外部依賴', 'stats.s4': '開源免費',
      'features.eyebrow': '功能特色', 'features.title': '該有的，<span class="grad">一個不少</span>',
      'features.sub': '從發帖互動到內容審核，一套外掛覆蓋社群營運的完整閉環。',
      'features.f1t': '靈活的版塊體系', 'features.f1d': '後台視覺化增刪改版塊，支援 emoji 圖示、描述與排序。刪除版塊會連帶清理其中所有內容。',
      'features.f2t': '主題與嵌套回覆', 'features.f2d': '首帖獨立展示、回覆單獨分頁。支援置頂、鎖定、編輯、刪除，版主可移動主題到其他版塊。',
      'features.f3t': '按讚與關注', 'features.f3d': '一鍵按讚，無重新整理更新。關注主題後，有新回覆立即收到站內通知與郵件提醒。',
      'features.f4t': '全站搜尋', 'features.f4d': '同時檢索主題標題、正文與所有帖子內容，快速找到需要的討論。',
      'features.f5t': 'Markdown 編輯器', 'features.f5d': '支援標題、粗體、斜體、程式碼區塊、引用、清單、連結、圖片與 @提及，輸入即時渲染。',
      'features.f6t': '內容與權限管理', 'features.f6d': '版主可管理全站內容；一般使用者只能編輯刪除自己的帖子。所有寫入均驗證 nonce 與權限。',
      'features.f7t': '後台管理面板', 'features.f7d': '概覽統計、版塊管理、主題管理、論壇設定、一鍵重設，五個頁面掌控全局。',
      'features.f8t': '響應式與深色模式', 'features.f8d': '行動裝置友善，自動適配系統深色模式。所有樣式以 fk- 前綴隔離，不與主題衝突。',
      'showcase.eyebrow': '介面預覽', 'showcase.title': '簡潔，<span class="grad">但不簡陋</span>',
      'showcase.sub': '現代化卡片佈局，清晰的資訊層級，深淺兩套配色自動切換。',
      'showcase.tabHome': '論壇首頁', 'showcase.tabTopic': '主題詳情', 'showcase.tabAdmin': '後台管理',
      'showcase.boardList': '版塊列表',
      'install.eyebrow': '三步上線', 'install.title': '部署，<span class="grad">比你想像的簡單</span>',
      'install.sub': '不需要命令列，不需要設定資料庫，不需要任何外部服務。',
      'install.s1t': '上傳外掛',
      'install.s1d': 'WordPress 後台 → 外掛 → 安裝外掛 → 上傳外掛，選擇 <code>forumkit.zip</code>，點擊安裝並啟用。',
      'install.s2t': '儲存固定連結', 'install.s2d': '進入 設定 → 固定連結，什麼都不用改，直接點「儲存變更」刷新偽靜態規則。',
      'install.s3t': '存取論壇',
      'install.s3d': '打開 <code>你的網域/forum/</code>，論壇已經就緒。啟用時會自動建表並寫入預設版塊。',
      'install.notice': '<strong>💡 提示：</strong>第 2 步不能跳過 —— 這是論壇頁面出現 404 的最常見原因。如果需要自訂網址，可以到「論壇 → 設定」修改 URL 前綴，儲存時會自動刷新規則。',
      'faq.eyebrow': '常見問題', 'faq.title': '你可能想問的<span class="grad">幾個問題</span>',
      'faq.q1': '存取 /forum/ 顯示 404 怎麼辦？',
      'faq.a1': '到「設定 → 固定連結」再點一次「儲存變更」刷新規則。如果主機是 Nginx 且沒有 WordPress 偽靜態規則，需要設定 <code>try_files $uri $uri/ /index.php?$args;</code>。',
      'faq.q2': '資料存在哪裡？需要額外資料庫嗎？',
      'faq.a2': '全部儲存在當前 WordPress 資料庫的 <code>wp_fk_*</code> 系列表中（共 6 張），不依賴任何外部資料庫服務。表前綴會跟隨站點的設定自動變化。',
      'faq.q3': '想恢復到剛裝好的狀態怎麼辦？',
      'faq.a3': '後台 → 論壇 → 重設論壇 → 「完全重設」。會清空全部資料、重建預設版塊、寫入歡迎主題、恢復所有設定為預設值，不需要卸載重裝。',
      'faq.q4': '可以自訂介面樣式嗎？',
      'faq.a4': '可以。把外掛的 <code>templates/forum-page.php</code> 複製到主題的 <code>forumkit/</code> 目錄下即可完全接管頁面渲染。所有 CSS 類別都以 <code>fk-</code> 為前綴，不會與主題衝突。',
      'faq.q5': '支援中文主題名嗎？網址會不會亂碼？',
      'faq.a5': '支援。主題別名會保留中文可讀形式，例如 <code>/forum/topic/如何用-wordpress-搭建高效能論壇/</code>，不會出現百分號編碼的亂碼。',
      'faq.q6': '卸載會刪除資料嗎？',
      'faq.a6': '在外掛列表點擊「刪除」會觸發卸載腳本，刪除所有論壇資料表。若想保留資料，請先「停用」而不要「刪除」。',
      'cta.badge': '開源 · 免費 · GPL-2.0', 'cta.title': '現在就給你的站台<br>加一個論壇',
      'cta.sub': '41 個檔案，70 KB，零外部依賴。下載後直接上傳到 WordPress 即可。',
      'cta.downloadBtn': '下載 forumkit.zip', 'cta.deployBtn': '部署指南', 'cta.releaseBtn': '跳轉到 Release',
      'cta.note': '需求：WordPress 6.0+ · PHP 7.4+',
      'footer.desc': '為 WordPress 打造的輕量社群論壇外掛。',
      'footer.resources': '資源', 'footer.docs': '文件', 'footer.installDoc': '外掛說明', 'footer.deployDoc': '部署指南'
    },

    'zh-Hans': {
      'nav.features': '功能', 'nav.showcase': '界面', 'nav.install': '安装', 'nav.faq': '常见问题',
      'nav.download': '下载插件', 'nav.quickstart': '快速开始', 'nav.menu': '打开菜单',
      'hero.badge': '🚀 版本 1.0.0 · 现已发布',
      'hero.title': '给你的 WordPress<br>加一个<span class="grad">真正的论坛</span>',
      'hero.sub': '版块、主题、嵌套回复、点赞、关注通知、全站搜索、内容审核与后台管理面板。自包含设计，不依赖任何外部服务，上传即用。',
      'hero.download': '⬇️ 免费下载', 'hero.guide': '📖 查看部署指南',
      'hero.meta1': '✅ GPL-2.0 开源', 'hero.meta2': '✅ 无需外部数据库', 'hero.meta3': '✅ 支持 PHP 7.4+',
      'mock.forumName': '社区论坛', 'mock.boards': '版块', 'mock.members': '会员', 'mock.newTopic': '发新帖',
      'mock.welcome': '欢迎来到我们的社区，一起交流分享', 'mock.welcomeFull': '欢迎来到我们的社区论坛，与大家交流分享。',
      'mock.topics': '主题', 'mock.posts': '帖子',
      'mock.b1title': '综合讨论', 'mock.b1desc': '日常闲聊、分享心得、结交朋友的地方',
      'mock.b2title': '技术与开发', 'mock.b2desc': '编程、工具、运维与经验交流',
      'mock.b3title': '求助问答', 'mock.b3desc': '遇到问题？在这里提问，大家一起想办法',
      'mock.b4title': '资源分享', 'mock.b4desc': '优质教程、工具与素材分享',
      'mock.b1latest': '最新：欢迎来到社区论坛！', 'mock.b2latest': '最新：如何用 WordPress 搭建论坛',
      'mock.b3latest': '最新：固定链接 404 怎么解决？', 'mock.b4latest': '最新：分享几个实用开发工具',
      'mock.like': '点赞 +1', 'mock.notify': '收到新回复',
      'mock.crumb': '论坛首页 / 综合讨论 / 欢迎来到社区论坛！',
      'mock.topicTitle': '分享几个实用的 WordPress 开发技巧',
      'mock.views': '浏览 328', 'mock.replies': '回复 12', 'mock.mod': '版主', 'mock.op': '楼主',
      'mock.daysAgo': '2 天前',
      'mock.postBody': '<strong>第一点</strong>：使用独立数据表，不要让帖子表膨胀。',
      'mock.quote': '引用一段话', 'mock.li1': '列表项一', 'mock.li2': '列表项二',
      'mock.replyTitle': '发表回复', 'mock.replyPlaceholder': '写下你的回复…支持基础 Markdown 语法', 'mock.send': '发布回复',
      'mock.adminTitle': '论坛概览', 'mock.wpAdmin': 'WordPress 后台',
      'mock.totalTopics': '主题总数', 'mock.totalPosts': '帖子总数', 'mock.totalMembers': '注册会员', 'mock.totalBoards': '版块数量',
      'mock.thTitle': '标题', 'mock.thBoard': '版块', 'mock.thAuthor': '作者', 'mock.thReplies': '回复',
      'mock.row2title': '固定链接 404 怎么解决？', 'mock.row3title': '资源分享：好用的开发工具合集',
      'stats.s1': '独立数据表', 'stats.s2': '伪静态路由', 'stats.s3': '外部依赖', 'stats.s4': '开源免费',
      'features.eyebrow': '功能特性', 'features.title': '该有的，<span class="grad">一个不少</span>',
      'features.sub': '从发帖互动到内容审核，一套插件覆盖社区运营的完整闭环。',
      'features.f1t': '灵活的版块体系', 'features.f1d': '后台可视化增删改版块，支持 emoji 图标、描述与排序。删除版块会连带清理其中所有内容。',
      'features.f2t': '主题与嵌套回复', 'features.f2d': '首帖独立展示、回复单独分页。支持置顶、锁定、编辑、删除，版主可移动主题到其他版块。',
      'features.f3t': '点赞与关注', 'features.f3d': '一键点赞，无刷新更新。关注主题后，有新回复立即收到站内通知与邮件提醒。',
      'features.f4t': '全站搜索', 'features.f4d': '同时检索主题标题、正文与所有帖子内容，快速找到需要的讨论。',
      'features.f5t': 'Markdown 编辑器', 'features.f5d': '支持标题、粗体、斜体、代码块、引用、列表、链接、图片与 @提及，输入即时渲染。',
      'features.f6t': '内容与权限管理', 'features.f6d': '版主可管理全站内容；普通用户只能编辑删除自己的帖子。所有写入均校验 nonce 与权限。',
      'features.f7t': '后台管理面板', 'features.f7d': '概览统计、版块管理、主题管理、论坛设置、一键重置，五个页面掌控全局。',
      'features.f8t': '响应式与深色模式', 'features.f8d': '移动端友好，自动适配系统深色模式。所有样式以 fk- 前缀隔离，不与主题冲突。',
      'showcase.eyebrow': '界面预览', 'showcase.title': '简洁，<span class="grad">但不简陋</span>',
      'showcase.sub': '现代化卡片布局，清晰的信息层级，深浅两套配色自动切换。',
      'showcase.tabHome': '论坛首页', 'showcase.tabTopic': '主题详情', 'showcase.tabAdmin': '后台管理',
      'showcase.boardList': '版块列表',
      'install.eyebrow': '三步上线', 'install.title': '部署，<span class="grad">比你想象的简单</span>',
      'install.sub': '不需要命令行，不需要配置数据库，不需要任何外部服务。',
      'install.s1t': '上传插件',
      'install.s1d': 'WordPress 后台 → 插件 → 安装插件 → 上传插件，选择 <code>forumkit.zip</code>，点击安装并启用。',
      'install.s2t': '保存固定链接', 'install.s2d': '进入 设置 → 固定链接，什么都不用改，直接点「保存更改」刷新伪静态规则。',
      'install.s3t': '访问论坛',
      'install.s3d': '打开 <code>你的域名/forum/</code>，论坛已经就绪。启用时会自动建表并写入默认版块。',
      'install.notice': '<strong>💡 提示：</strong>第 2 步不能跳过 —— 这是论坛页面出现 404 的最常见原因。如果需要自定义地址，可以到「论坛 → 设置」修改 URL 前缀，保存时会自动刷新规则。',
      'faq.eyebrow': '常见问题', 'faq.title': '你可能想问的<span class="grad">几个问题</span>',
      'faq.q1': '访问 /forum/ 显示 404 怎么办？',
      'faq.a1': '到「设置 → 固定链接」再点一次「保存更改」刷新规则。如果主机是 Nginx 且没有 WordPress 伪静态规则，需要配置 <code>try_files $uri $uri/ /index.php?$args;</code>。',
      'faq.q2': '数据存在哪里？需要额外数据库吗？',
      'faq.a2': '全部保存在当前 WordPress 数据库的 <code>wp_fk_*</code> 系列表中（共 6 张），不依赖任何外部数据库服务。表前缀会跟随站点的设置自动变化。',
      'faq.q3': '想恢复到刚装好的状态怎么办？',
      'faq.a3': '后台 → 论坛 → 重置论坛 → 「完全重置」。会清空全部数据、重建默认版块、写入欢迎主题、恢复所有设置为默认值，不需要卸载重装。',
      'faq.q4': '可以自定义界面样式吗？',
      'faq.a4': '可以。把插件的 <code>templates/forum-page.php</code> 复制到主题的 <code>forumkit/</code> 目录下即可完全接管页面渲染。所有 CSS 类都以 <code>fk-</code> 为前缀，不会与主题冲突。',
      'faq.q5': '支持中文主题名吗？URL 会不会乱码？',
      'faq.a5': '支持。主题别名会保留中文可读形式，例如 <code>/forum/topic/如何用-wordpress-搭建高性能论坛/</code>，不会出现百分号编码的乱码。',
      'faq.q6': '卸载会删除数据吗？',
      'faq.a6': '在插件列表点击「删除」会触发卸载脚本，删除所有论坛数据表。若想保留数据，请先「停用」而不要「删除」。',
      'cta.badge': '开源 · 免费 · GPL-2.0', 'cta.title': '现在就给你的站点<br>加一个论坛',
      'cta.sub': '41 个文件，70 KB，零外部依赖。下载后直接上传到 WordPress 即可。',
      'cta.downloadBtn': '下载 forumkit.zip', 'cta.deployBtn': '部署指南', 'cta.releaseBtn': '跳转到 Release',
      'cta.note': '要求：WordPress 6.0+ · PHP 7.4+',
      'footer.desc': '为 WordPress 打造的轻量社区论坛插件。',
      'footer.resources': '资源', 'footer.docs': '文档', 'footer.installDoc': '插件说明', 'footer.deployDoc': '部署指南'
    },

    'en': {
      'nav.features': 'Features', 'nav.showcase': 'Preview', 'nav.install': 'Install', 'nav.faq': 'FAQ',
      'nav.download': 'Download', 'nav.quickstart': 'Get Started', 'nav.menu': 'Open menu',
      'hero.badge': '🚀 Version 1.0.0 · Out Now',
      'hero.title': 'A <span class="grad">real forum</span><br>for your WordPress',
      'hero.sub': 'Boards, topics, nested replies, likes, follow notifications, site-wide search, moderation and an admin panel. Self-contained with zero external services — upload and go.',
      'hero.download': '⬇️ Download Free', 'hero.guide': '📖 Deployment Guide',
      'hero.meta1': '✅ GPL-2.0 Open Source', 'hero.meta2': '✅ No External Database', 'hero.meta3': '✅ PHP 7.4+',
      'mock.forumName': 'Community Forum', 'mock.boards': 'Boards', 'mock.members': 'Members', 'mock.newTopic': 'New Topic',
      'mock.welcome': 'Welcome to our community — join the conversation',
      'mock.welcomeFull': 'Welcome to our community forum. Share ideas and connect with others.',
      'mock.topics': 'topics', 'mock.posts': 'posts',
      'mock.b1title': 'General Discussion', 'mock.b1desc': 'Casual chat, sharing ideas and meeting people',
      'mock.b2title': 'Tech & Development', 'mock.b2desc': 'Coding, tools, ops and lessons learned',
      'mock.b3title': 'Help & Support', 'mock.b3desc': 'Stuck on something? Ask here and get help',
      'mock.b4title': 'Resources', 'mock.b4desc': 'Tutorials, tools and useful assets',
      'mock.b1latest': 'Latest: Welcome to the community forum!', 'mock.b2latest': 'Latest: How to build a forum with WordPress',
      'mock.b3latest': 'Latest: How to fix a 404 on permalinks?', 'mock.b4latest': 'Latest: A few handy dev tools',
      'mock.like': 'Liked +1', 'mock.notify': 'New reply received',
      'mock.crumb': 'Forum Home / General Discussion / Welcome to the community forum!',
      'mock.topicTitle': 'A few practical WordPress development tips',
      'mock.views': '328 views', 'mock.replies': '12 replies', 'mock.mod': 'Moderator', 'mock.op': 'OP',
      'mock.daysAgo': '2 days ago',
      'mock.postBody': '<strong>First</strong>: use dedicated tables so your post table stays lean.',
      'mock.quote': 'A quoted passage', 'mock.li1': 'List item one', 'mock.li2': 'List item two',
      'mock.replyTitle': 'Post a Reply', 'mock.replyPlaceholder': 'Write your reply… basic Markdown supported', 'mock.send': 'Post Reply',
      'mock.adminTitle': 'Forum Overview', 'mock.wpAdmin': 'WordPress Admin',
      'mock.totalTopics': 'Total Topics', 'mock.totalPosts': 'Total Posts', 'mock.totalMembers': 'Members', 'mock.totalBoards': 'Boards',
      'mock.thTitle': 'Title', 'mock.thBoard': 'Board', 'mock.thAuthor': 'Author', 'mock.thReplies': 'Replies',
      'mock.row2title': 'How to fix a 404 on permalinks?', 'mock.row3title': 'Resources: useful dev tools collection',
      'stats.s1': 'Dedicated Tables', 'stats.s2': 'Pretty Routes', 'stats.s3': 'External Deps', 'stats.s4': 'Open Source',
      'features.eyebrow': 'FEATURES', 'features.title': 'Everything you need, <span class="grad">nothing you don\'t</span>',
      'features.sub': 'From posting to moderation, one plugin covers the full community lifecycle.',
      'features.f1t': 'Flexible Boards', 'features.f1d': 'Create, edit and reorder boards visually in the admin, with emoji icons and descriptions. Deleting a board cleans up its content too.',
      'features.f2t': 'Topics & Nested Replies', 'features.f2d': 'First post shown separately, replies paginated independently. Pin, lock, edit and delete, or let moderators move topics between boards.',
      'features.f3t': 'Likes & Following', 'features.f3d': 'One-click likes with instant updates. Follow a topic to receive in-site and email notifications on new replies.',
      'features.f4t': 'Site-Wide Search', 'features.f4d': 'Search topic titles, bodies and every reply at once to find the discussion you need.',
      'features.f5t': 'Markdown Editor', 'features.f5d': 'Headings, bold, italic, code blocks, quotes, lists, links, images and @mentions — rendered as you type.',
      'features.f6t': 'Moderation & Permissions', 'features.f6d': 'Moderators manage all content; regular users can only edit or delete their own posts. Every write checks nonce and capabilities.',
      'features.f7t': 'Admin Dashboard', 'features.f7d': 'Overview stats, board management, topic management, settings and one-click reset — five screens to run everything.',
      'features.f8t': 'Responsive & Dark Mode', 'features.f8d': 'Mobile-friendly with automatic dark mode. All styles are prefixed with fk- so they never clash with your theme.',
      'showcase.eyebrow': 'PREVIEW', 'showcase.title': 'Clean, <span class="grad">never bare-bones</span>',
      'showcase.sub': 'Modern card layout, clear information hierarchy, and light/dark palettes that switch automatically.',
      'showcase.tabHome': 'Forum Home', 'showcase.tabTopic': 'Topic View', 'showcase.tabAdmin': 'Admin Panel',
      'showcase.boardList': 'Boards',
      'install.eyebrow': 'THREE STEPS', 'install.title': 'Deployment, <span class="grad">simpler than you think</span>',
      'install.sub': 'No command line, no database setup, no external services.',
      'install.s1t': 'Upload the Plugin',
      'install.s1d': 'In WordPress go to Plugins → Add New → Upload Plugin, pick <code>forumkit.zip</code>, then install and activate.',
      'install.s2t': 'Save Permalinks', 'install.s2d': 'Go to Settings → Permalinks and click "Save Changes" without changing anything to flush rewrite rules.',
      'install.s3t': 'Visit Your Forum',
      'install.s3d': 'Open <code>yourdomain.com/forum/</code> — your forum is ready. Activation creates the tables and default boards automatically.',
      'install.notice': '<strong>💡 Note:</strong> Do not skip step 2 — it is the most common cause of a 404 on the forum page. To use a custom path, change the URL prefix under Forum → Settings; saving flushes the rules automatically.',
      'faq.eyebrow': 'FAQ', 'faq.title': '<span class="grad">Questions</span> you might have',
      'faq.q1': 'Visiting /forum/ shows a 404. What now?',
      'faq.a1': 'Go to Settings → Permalinks and click "Save Changes" once more to flush the rules. On Nginx without WordPress rewrite rules, add <code>try_files $uri $uri/ /index.php?$args;</code>.',
      'faq.q2': 'Where is the data stored? Do I need another database?',
      'faq.a2': 'Everything lives in 6 <code>wp_fk_*</code> tables inside your current WordPress database. No external database service is needed, and the prefix follows your site settings.',
      'faq.q3': 'How do I reset everything to a fresh install?',
      'faq.a3': 'Admin → Forum → Reset Forum → "Full Reset". It clears all data, recreates default boards, adds the welcome topic and restores default settings — no reinstall needed.',
      'faq.q4': 'Can I customize the appearance?',
      'faq.a4': 'Yes. Copy <code>templates/forum-page.php</code> into your theme\'s <code>forumkit/</code> folder to take full control of rendering. All CSS classes use the <code>fk-</code> prefix and will not conflict with your theme.',
      'faq.q5': 'Does it support non-ASCII topic titles in URLs?',
      'faq.a5': 'Yes. Slugs keep readable characters, e.g. <code>/forum/topic/building-a-forum-with-wordpress/</code>, with no percent-encoded gibberish.',
      'faq.q6': 'Does uninstalling delete my data?',
      'faq.a6': 'Clicking "Delete" in the Plugins list triggers the uninstall script and drops all forum tables. To keep your data, choose "Deactivate" instead.',
      'cta.badge': 'Open Source · Free · GPL-2.0', 'cta.title': 'Add a forum to your site<br>today',
      'cta.sub': '41 files, 70 KB, zero external dependencies. Download and upload straight to WordPress.',
      'cta.downloadBtn': 'Download forumkit.zip', 'cta.deployBtn': 'Deployment Guide', 'cta.releaseBtn': 'View on GitHub Releases',
      'cta.note': 'Requires WordPress 6.0+ · PHP 7.4+',
      'footer.desc': 'A lightweight community forum plugin for WordPress.',
      'footer.resources': 'Resources', 'footer.docs': 'Docs', 'footer.installDoc': 'Plugin Guide', 'footer.deployDoc': 'Deployment'
    }
  };

  var STORAGE_KEY = 'forumkit_lang';

  function detect() {
    var params = new URLSearchParams(window.location.search);
    var query = (params.get('lang') || '').toLowerCase();
    if (query === 'en' || query === 'zh-hant' || query === 'zh-hans' || query === 'zh-tw' || query === 'zh-cn') {
      return normalize(query);
    }

    try {
      var saved = localStorage.getItem(STORAGE_KEY);
      if (saved && DICT[saved]) return saved;
    } catch (e) {}

    var langs = navigator.languages || [navigator.language || ''];
    for (var i = 0; i < langs.length; i++) {
      var l = String(langs[i]).toLowerCase();
      if (l.indexOf('zh') === 0) {
        if (l.indexOf('hant') !== -1 || l.indexOf('tw') !== -1 || l.indexOf('hk') !== -1 || l.indexOf('mo') !== -1) {
          return 'zh-Hant';
        }
        if (l.indexOf('hans') !== -1 || l.indexOf('cn') !== -1 || l.indexOf('sg') !== -1) {
          return 'zh-Hans';
        }
        return 'zh-Hant';
      }
      if (l.indexOf('en') === 0) return 'en';
    }
    return 'zh-Hant';
  }

  function normalize(code) {
    var c = String(code).toLowerCase();
    if (c === 'zh-tw' || c === 'zh-hk' || c === 'zh-mo' || c === 'zh-hant') return 'zh-Hant';
    if (c === 'zh-cn' || c === 'zh-sg' || c === 'zh-hans') return 'zh-Hans';
    if (c === 'en') return 'en';
    return 'zh-Hant';
  }

  function apply(lang, updateUrl) {
    if (!DICT[lang]) lang = 'zh-Hant';
    var dict = DICT[lang];
    var meta = META[lang];

    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      var val = dict[el.getAttribute('data-i18n')];
      if (val !== undefined) el.textContent = val;
    });
    document.querySelectorAll('[data-i18n-html]').forEach(function (el) {
      var val = dict[el.getAttribute('data-i18n-html')];
      if (val !== undefined) el.innerHTML = val;
    });
    document.querySelectorAll('[data-i18n-aria]').forEach(function (el) {
      var val = dict[el.getAttribute('data-i18n-aria')];
      if (val !== undefined) el.setAttribute('aria-label', val);
    });

    document.documentElement.lang = meta.htmlLang;
    document.title = meta.title;
    var desc = document.querySelector('meta[name="description"]');
    if (desc) desc.setAttribute('content', meta.description);

    var current = document.getElementById('langCurrent');
    if (current) current.textContent = meta.label;
    document.querySelectorAll('#langMenu [data-lang]').forEach(function (btn) {
      btn.classList.toggle('selected', btn.getAttribute('data-lang') === lang);
      btn.setAttribute('aria-selected', btn.getAttribute('data-lang') === lang ? 'true' : 'false');
    });

    try { localStorage.setItem(STORAGE_KEY, lang); } catch (e) {}

    if (updateUrl) {
      try {
        var url = new URL(window.location.href);
        url.searchParams.set('lang', lang);
        window.history.replaceState(null, '', url.toString());
      } catch (e) {}
    }
  }

  function init() {
    var lang = detect();
    apply(lang, false);

    var btn = document.getElementById('langBtn');
    var menu = document.getElementById('langMenu');
    var wrap = document.getElementById('langSwitch');
    if (!btn || !menu || !wrap) return lang;

    function close() {
      menu.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    menu.querySelectorAll('[data-lang]').forEach(function (opt) {
      opt.addEventListener('click', function (e) {
        e.stopPropagation();
        apply(opt.getAttribute('data-lang'), true);
        close();
      });
    });

    document.addEventListener('click', function (e) {
      if (!wrap.contains(e.target)) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });

    return lang;
  }

  global.ForumKitI18n = { init: init, apply: apply, detect: detect, languages: META };
})(window);
