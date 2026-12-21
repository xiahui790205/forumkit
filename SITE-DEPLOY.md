# ForumKit 官网部署说明

这是 WordPress 插件列表里「**造访外挂网站**」链接对应的展示站点。

## 目录内容

```
forumkit-site/
├── index.html          # 官网首页（单页）
├── assets/
│   ├── css/style.css   # 样式
│   └── js/main.js      # 交互
├── forumkit.zip        # 插件下载包（点击「免费下载」直接下载）
├── INSTALL.md          # 插件说明文档
└── DEPLOY.md           # 插件部署指南
```

纯静态站点，无任何后端依赖，可部署到任意静态托管。

---

## 部署方式

### 方式一：GitHub Pages（免费，推荐）

1. 新建 GitHub 仓库，比如 `forumkit-site`
2. 把 `forumkit-site/` 里的**全部内容**上传到仓库根目录（不是把整个文件夹传上去）
3. 仓库 → **Settings** → **Pages** → Source 选 `main` / `root` → 保存
4. 等待 1–2 分钟，访问 `https://你的用户名.github.io/forumkit-site/`

### 方式二：任意静态主机 / 虚拟主机

用 FTP 或文件管理器把 `forumkit-site/` 里的**全部内容**上传到网站根目录（如 `public_html/`），然后访问域名即可。

兼容：宝塔面板静态站点、Netlify、Vercel、Cloudflare Pages、腾讯云 COS 静态托管、阿里云 OSS 静态网站等。

### 方式三：本地预览

```bash
cd forumkit-site
python -m http.server 8000
```
浏览器打开 `http://localhost:8000`。

---

## 部署后必做：更新插件里的链接

WordPress 插件列表中的「造访外挂网站」链接，取自插件主文件头部的 `Plugin URI` 字段。默认指向占位地址，部署官网后要改成你的实际网址。

打开 `forumkit/forumkit.php`，修改第 4 行：

```php
 * Plugin URI:  https://你的官网地址
```

同理可改 `Author URI` 和 `Author`。改完重新打包 `forumkit.zip` 并替换官网上的下载包。

> 如果只改链接、不重新打包，用户看到的仍是旧地址。两处都要更新。

---

## 自定义要点

| 想改什么 | 改哪里 |
|---|---|
| 站点标题 / 描述 | `index.html` 的 `<title>` 和 `<meta name="description">` |
| 主色 | `assets/css/style.css` 顶部的 `--primary` 变量 |
| 下载按钮地址 | `index.html` 中 `href="forumkit.zip"` |
| 功能文案 | `index.html` 的 `#features` 区块 |
| 界面截图演示 | `index.html` 的 `#showcase` 区块（纯 CSS 绘制，无图片依赖） |
| FAQ | `index.html` 的 `#faq` 区块 `<details>` 元素 |

---

## 验证清单

- [ ] 首页能打开，样式正常
- [ ] 顶部导航锚点跳转正常
- [ ] 「界面预览」三个标签可切换
- [ ] 「免费下载」能下载到 `forumkit.zip`
- [ ] 手机浏览器访问排版正常
- [ ] 插件的 `Plugin URI` 已指向官网地址
