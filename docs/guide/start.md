---
description: Explore BlogHub features for editors and theme developers and check OctoberCMS compatibility.
---

# Getting Started

**BlogHub is an OctoberCMS plugin that extends RainLab.Blog.** You keep your
existing posts, categories and theme. Editors get additional controls in the
blog backend, and theme developers choose what readers see using CMS components
and Twig.

## Features

### Publishing and moderation

- Moderate [threaded comments](./discussion.md) with replies, votes and favourites.
- Protect comment forms with a [honeypot and CAPTCHA](../reference/backend.md#discussion-defaults).
- Highlight [featured tags](./archives.md#follow-a-tag) with colours and descriptions.
- Track [views and visitors](./visitors.md) for each article.
- Review comments, posts and publication statistics in [dashboard widgets](../reference/dashboard.md).

### Themes and navigation

- Define [custom post fields](./fields.md) globally or for individual themes.
- Build [author, date and tag archives](./archives.md) with CMS components.
- Suggest [related or random posts](../reference/posts.md#what-to-read-next) and link to the previous and next articles.
- Display [author profiles](../reference/posts.md#author-profiles) and [post metadata](../reference/posts.md#article-details) in Twig.

BlogHub is open source and free to use under the [MIT licence](https://github.com/RatMD/bloghub-plugin/blob/next/LICENSE.md).  
See it in action in the [NewsHub demo](https://themes.rat.md/newshub).

## Requirements

> [!CAUTION]
> BlogHub 1.5 is the final 1.x release and the last to support OCv3. **BlogHub 2 requires OCv4.**

- **PHP** 8.0 or later within PHP 8. Use the higher minimum required by your OctoberCMS installation.
- [OctoberCMS](https://octobercms.com/) 3.1+ or 4.x.
- [RainLab.Blog](https://octobercms.com/plugin/rainlab-blog) 1.x on OCv3 and OCv4. On OCv4.2+ you can also use 2.x from 2.0.2 onwards.
- [Gregwar/Captcha](https://github.com/Gregwar/Captcha) `^1.2`, installed by Composer.

### Supported Plugins

RainLab.Blog is the only required OctoberCMS plugin. The following integrations are optional.

- [RainLab.User](https://octobercms.com/plugin/rainlab-user) 3.x lets signed-in members comment.
- [RainLab.Pages](https://octobercms.com/plugin/rainlab-pages) 2.x or 3.x lets you link to a static terms of service page. Pages 3.x requires OCv4.4+.
- [RainLab.Translate](https://octobercms.com/plugin/rainlab-translate) 2.x supports multilingual sites.

## Choose a compatible combination

We tested BlogHub 1.5 with the following versions.

| October CMS | RainLab.Blog |
| --- | --- |
| 3.7.19 | 1.7.3 |
| 4.4.15 | 1.7.3 or 2.0.2 |

Stay on Blog 1.x on OCv3. Blog 2.0.1 uses a translation trait missing from
OCv3, and Blog 2.0.2 requires October Rain 4.2 or later.

The [Usage guide](./usage.md) assumes your theme has a single-post page.
You can follow it with your existing theme or with NewsHub.

## Where to go next

<span id="install-the-plugins"></span>
<span id="choose-a-blog-version"></span>
<span id="work-from-a-checkout"></span>
<span id="add-a-discussion-to-an-article"></span>
<span id="check-the-result"></span>
<span id="removing-bloghub"></span>

- **New site** — [install the plugins](./installation.md) and check the backend menus.
- **Development site** — [work from a checkout](./installation.md#work-from-a-checkout).
- **Removing the plugin** — [check dependencies and back up your data](./installation.md#removing-bloghub).
- **Already installed** — [configure your first discussion](./usage.md) on an existing post.
- **Older BlogHub site** — [check the changes in 1.5](./upgrade.md) before updating.
- **Building a theme** — [choose a component](../reference/overview.md) and inspect its templates.
