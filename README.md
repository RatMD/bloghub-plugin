BlogHub - Comments, Tags and Archives for RainLab.Blog
======================================================

**BlogHub** extends RainLab.Blog for OctoberCMS with tools for editors and theme developers. Editors 
can highlight topics with featured tags, moderate discussions and see which posts attract the most 
readers.

Theme developers can define custom fields for individual themes and use them in Twig to display a 
subtitle or choose an article layout. Ready-made CMS components let readers browse posts by author, 
date or tag, whether you use NewsHub or build your own theme.

- [Source Code](https://github.com/RatMD/bloghub-plugin)
- [Documentation](https://docs.rat.md/bloghub-plugin)
- [Demonstration](https://themes.rat.md/newshub)
- [OctoberCMS Marketplace](https://octobercms.com/plugin/ratmd-bloghub)

## Features

- Moderate **threaded comments** with replies, votes and favorites.
- Protect comment forms with a **honeypot and CAPTCHA**.
- Define **custom post fields** globally or for individual themes.
- Highlight **featured tags** with colors and descriptions.
- Create **author, date and tag archives** with CMS components.
- Track **views and visitors** for each post.
- Review comments, posts and statistics in **dashboard widgets**.
- Display **related or random posts** and links to adjacent articles.
- Access **author profiles and post metadata** in Twig templates.
- Free/To/Use - MIT Licensed and Open Source <3

## Requirements

BlogHub 1.5 is the final 1.x release and the last to support OctoberCMS 3.

- PHP 8.0+ or the higher version required by your OctoberCMS installation
- [OctoberCMS](https://octobercms.com/) 3.1+ or 4.x
- [RainLab.Blog](https://octobercms.com/plugin/rainlab-blog) 1.x or 2.x
- [Gregwar/Captcha](https://github.com/Gregwar/Captcha) `^1.2`, installed by Composer

Use RainLab.Blog 1.x on OctoberCMS 3. On OctoberCMS 4.2+, you can also use RainLab.Blog 2.x. See 
the [upgrade notes](UPGRADE.md) for tested versions and replacements for deprecated methods and 
components.

### Supported Plugins

RainLab.Blog is the only required OctoberCMS plugin. These plugins are optional.

- [RainLab.User](https://octobercms.com/plugin/rainlab-user) 3.x for comments from signed-in members.
- [RainLab.Pages](https://octobercms.com/plugin/rainlab-pages) 2.x or 3.x for linking to a static terms of service page. Pages 3.x requires OctoberCMS 4.4+.
- [RainLab.Translate](https://octobercms.com/plugin/rainlab-translate) 2.x for multilingual sites.

## Thanks to

- [OctoberCMS](https://octobercms.com/) and [Laravel](https://laravel.com/) for the plugin framework, models and backend tools.
- [RainLab.Blog](https://github.com/rainlab/blog-plugin) for the publishing tools that BlogHub extends.
- [Twig](https://twig.symfony.com/) for rendering components and partials.
- [Gregwar/Captcha](https://github.com/Gregwar/Captcha) for comment form verification.

## Support

The [BlogHub documentation](DOCS.md) covers components, model extensions and
Twig examples. See the [NewsHub documentation](https://docs.rat.md/newshub)
to learn how the demo theme uses BlogHub.

**Author archives:** Set a public author slug for each backend user to keep
login names out of archive URLs. You can also disable the login fallback in
the `bloghubBase` component.

**Comments:** Include `{% framework %}` in your layout so the comment form
can submit AJAX requests.

- [Report a bug or request a feature](https://github.com/RatMD/bloghub-plugin/issues)
- [Read the changelog](CHANGELOG.md)
- [Contact us by email](mailto:info@rat.md)

## Copyright & License

Published under the [MIT License](LICENSE.md). \
Copyright © 2021 - 2026 Sam <sam@rat.md> (https://rat.md)

rat.md is an open-source initiative by pytesNET.
