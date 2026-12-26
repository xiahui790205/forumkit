# ForumKit 官网部署说明

这是 WordPress 插件列表里「**造访外挂网站**」链接对应的展示站点。

## 目录内容

```
forumkit-site/
├── index.html          # 官网首页（单页）
├── assets/
│   ├── css/style.css   # 样式
│   ├── js/i18n.js      # 多语言字典与切换逻辑
│   └── js/main.js      # 交互
├── forumkit.zip        # 插件下载包（点击「免费下载」直接下载）
├── INSTALL.md          # 插件说明文档
└── DEPLOY.md           # 插件部署指南
```

纯静态站点，无任何后端依赖，可部署到任意静态托管。

## 多语言

默认提供 **繁體中文 / 简体中文 / English** 三种语言，导航栏右上角可即时切换：

- 自动按浏览器语言选择（繁中地区 → 繁中，简中地区 → 简中，英文 → English，其余默认繁中）
- 选择保存在 `localStorage`，下次访问自动沿用
- 支持 `?lang=zh-Hant`、`?lang=zh-Hans`、`?lang=en` 参数直接指定语言，方便分享特定语言链接
- 切换时同步更新 `<html lang>`、`<title>` 和 `<meta name="description">`

新增语言：在 `assets/js/i18n.js` 的 `META` 和 `DICT` 中加入对应语言，并在 `index.html` 的 `#langMenu` 加一个选项即可。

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

WordPress 插件列表中的「造访外挂网站」链接，取自插件主文件头部的 `Plugin URI` 字段。当前已设为 `https://xiahui790205.github.io/forumkit`，如果换域名，打开 `forumkit/forumkit.php` 修改第 4 行：

```php
 * Plugin URI:  https://你的官网地址
```

改完重新打包 `forumkit.zip` 并替换官网上的下载包。

> 如果只改链接、不重新打包，用户看到的仍是旧地址。两处都要更新。

---

## 自定义要点

| 想改什么 | 改哪里 |
|---|---|
| 各语言文案 | `assets/js/i18n.js` 的 `DICT`（以及 `index.html` 中的默认繁中文案） |
| 语言列表 / 默认语言 | `assets/js/i18n.js` 的 `META`、`detect()` 和 `index.html` 的 `#langMenu` |
| 主色 | `assets/css/style.css` 顶部的 `--primary` 变量 |
| 下载按钮地址 | `index.html` 中 `href="forumkit.zip"` |
| 页面结构 | `index.html`（文本均带 `data-i18n` 标记） |

---

## 验证清单

- [ ] 首页能打开，样式正常
- [ ] 顶部导航锚点跳转正常
- [ ] 语言切换正常，三语文案齐全，刷新后保持选择
- [ ] 「界面预览」三个标签可切换
- [ ] 「免费下载」能下载到 `forumkit.zip`
- [ ] 「跳轉到 Release」按鈕能打开 GitHub Release 页面
- [ ] 手机浏览器访问排版正常
- [ ] 插件的 `Plugin URI` 已指向官网地址
