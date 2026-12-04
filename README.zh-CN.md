# 浏览历史（Flarum）

[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Flarum 2](https://img.shields.io/badge/flarum-2.x-e7672e.svg)](https://flarum.org)

[English](README.md) | 简体中文

给 Flarum 2 加一个**浏览历史**页面：会员看过的帖子都记在这里，最近看的排在最上面，昨天看过的帖子随时能找回来。浏览历史只有本人能看到。

由 [X Theme](https://x.it6.cc)（一款 X 风格的 Flarum 主题）制作。不装这个主题也能用，任何 Flarum 2 论坛都可以。在线演示：<https://x.it6.cc>（用演示账号登录，打开几个帖子，再进「History」）。

| 电脑 | 手机 |
| --- | --- |
| <img src="docs/screenshots/desktop.png" alt="电脑端浏览历史" width="560"> | <img src="docs/screenshots/mobile.png" alt="手机端浏览历史" width="260"> |

## 功能

- **浏览历史页面**：地址 `/history`，左侧导航有入口，只对登录会员显示。
- **最近看的在最上面**：再次打开某个帖子，它会回到最上面；每个帖子只出现一次。
- **和首页同一种列表**：用的是 Flarum 自带的帖子列表，外观和论坛、主题一致，往下滚动自动加载更多；权限照常生效，已隐藏或删除的帖子、看不到的标签都不会出现。
- **单条移除**：在浏览历史页，帖子的菜单里有「从浏览历史中移除」。
- **清空**全部浏览历史（会先确认）。
- **暂停记录**：暂停期间打开的帖子不会记入，按会员分别保存。
- **自动清理**：每人只保留最近 1000 条，超过 180 天的会删掉。
- **开销小**：每个会员和帖子只占一行，在打开帖子的那次请求里顺带写入，不额外发请求。
- 支持英文和简体中文。

## API

- `GET /api/discussions?filter[viewed]=1`：当前用户的浏览历史，最近的在前；`filter[-viewed]=1` 则是没看过的帖子。
- `DELETE /api/history`：清空当前用户的浏览历史。
- `DELETE /api/history/{帖子ID}`：移除一条。
- 用户偏好 `historyPaused`（布尔值）。

## 安装

```sh
composer require nwnuyhs/flarum-history
php flarum migrate
php flarum cache:clear
```

然后在后台启用 **Browsing History**。

## 更新

```sh
composer update nwnuyhs/flarum-history
php flarum migrate
php flarum cache:clear
```

## 链接

- [源代码](https://github.com/nwnuyhs/flarum-history)
- [反馈问题](https://github.com/nwnuyhs/flarum-history/issues)
- [X Theme](https://x.it6.cc)

MIT 许可。
