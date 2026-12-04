# Browsing History for Flarum

[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Flarum 2](https://img.shields.io/badge/flarum-2.x-e7672e.svg)](https://flarum.org)

English | [简体中文](README.zh-CN.md)

A **History** page for Flarum 2: every discussion a member opens, most recent first, so they can find that thread they read yesterday. Only the member can see their own history.

Made by [X Theme](https://x.it6.cc), an X-style theme for Flarum. It also works without the theme, on any Flarum 2 forum. Live demo: <https://x.it6.cc> (sign in with the demo account, open a few discussions, then go to History).

| Desktop | Phone |
| --- | --- |
| <img src="docs/screenshots/desktop.png" alt="History page on desktop" width="560"> | <img src="docs/screenshots/mobile.png" alt="History page on a phone" width="260"> |

## Features

- **History page** at `/history`, linked from the side navigation, for signed-in members only.
- **Most recent first**: opening a discussion again moves it back to the top. Each discussion appears once.
- **Same list as the home page**: it uses Flarum's own discussion list, so it looks like the rest of your forum and theme, loads more as you scroll, and respects permissions (hidden or deleted discussions and tags the member can't see never show up).
- **Remove one**: a discussion's menu on the History page has **Remove from history**.
- **Clear** the whole history (asks first).
- **Pause history**: while paused, the discussions a member opens aren't added. Saved per member.
- **Tidy by itself**: keeps the newest 1,000 discussions per member and nothing older than 180 days.
- **Light**: one row per member and discussion, written when the discussion is opened (the same request that loads it, no extra request).
- English and Simplified Chinese.

## API

- `GET /api/discussions?filter[viewed]=1`: the actor's history, most recent first. `filter[-viewed]=1` gives the discussions they haven't opened.
- `DELETE /api/history`: clear the actor's history.
- `DELETE /api/history/{discussionId}`: remove one discussion.
- User preference `historyPaused` (boolean).

## Install

```sh
composer require nwnuyhs/flarum-history
php flarum migrate
php flarum cache:clear
```

Then enable **Browsing History** in the admin panel.

## Update

```sh
composer update nwnuyhs/flarum-history
php flarum migrate
php flarum cache:clear
```

## Links

- [Source code](https://github.com/nwnuyhs/flarum-history)
- [Report an issue](https://github.com/nwnuyhs/flarum-history/issues)
- [X Theme](https://x.it6.cc)

MIT licensed.
