---
description: Install, update or remove BlogHub and check the RainLab.Blog dependency.
---

# Installation

Check the [requirements](./start.md) first. Run the commands from the CMS project root.

## Install the plugins

For an existing installation, start with [Upgrading to 1.5](./upgrade.md).
For a new site, choose **one** of the following installation methods.

### Marketplace installation

1. Add [RainLab.Blog](https://octobercms.com/plugin/rainlab-blog) and
   [BlogHub](https://octobercms.com/plugin/ratmd-bloghub) to the same Marketplace project.
2. Connect your OctoberCMS installation to that project and install the
   plugins through the backend plugin manager. OctoberCMS uses BlogHub's
   dependency declaration to determine the installation order.
3. Check that both plugins are enabled. If RainLab.Blog is missing, install
   a [compatible version](./start.md#choose-a-compatible-combination) before enabling BlogHub.

You can now [verify the installation](#verify-the-installation).

### Manual installation

**Install and enable RainLab.Blog before installing BlogHub.** This also
applies if you plan to copy BlogHub from a source checkout.

#### Choose a Blog version

Run `php artisan plugin:list` first. Skip the Blog installation if you
already have a compatible version. For OCv3, or an OCv4 site that needs
Blog 1.x, use the 1.7 line as your starting point.

```sh
php artisan plugin:install RainLab.Blog --want=1.7
```

For OCv4.2+ you can instead install Blog 2.x starting at 2.0.2.
This example pins the tested release.

```sh
php artisan plugin:install RainLab.Blog --want=2.0.2
```

If Composer blocks Blog 1.7.3 because it requires `composer/installers` 1.x,
check your CMS project's dependency constraints before continuing. Keep
Composer's security checks enabled.

#### Install BlogHub

Confirm that RainLab.Blog is active, then run the following commands.
OctoberCMS expands `--want=1.5` to the compatible `^1.5` range.
For a source checkout, [skip this command](#work-from-a-checkout).

```sh
php artisan plugin:install RatMD.BlogHub --want=1.5
php artisan plugin:list
```

#### Work from a checkout

For an isolated development site, put the [plugin source](https://github.com/RatMD/bloghub-plugin)
in `plugins/ratmd/bloghub`. Keep a single copy. Check the dependencies in the
plugin's `composer.json`, including `gregwar/captcha`, against the root Composer
project. A directory copied by hand does not install its PHP dependencies.
Use `php artisan october:migrate` on the development database after installing
them. This runs **all pending migrations** on that site.

## Verify the installation

Run `php artisan plugin:list` and check both versions. Open **Blog** in the
backend. Look for **Tags** and **Comments**, then open a post and check its
**Comments** tab. If a menu or dependency is missing, see
[Troubleshooting](./troubleshooting.md).

Continue with [Usage](./usage.md) to add your first discussion.

## Update an existing site

Back up the database, theme and Composer files. On staging, follow the
[1.5 upgrade checklist](./upgrade.md) and check the version constraint in the
root Composer project. Keep the 1.x constraint if this site still runs OCv3.

For a Marketplace installation, use the backend update screen and review
the proposed versions before applying updates. For a Composer deployment,
update the dependency in development, review the lock file and deploy it
with your usual migration step. Check `php artisan plugin:list` and test
a published article, an archive and a reply before going live.

## Removing BlogHub

Back up the database, media and theme first. Check dependent themes such as
NewsHub, remove BlogHub components and Twig calls from your active layouts
and switch to a compatible theme before uninstalling. A plugin rollback can
remove comments, tag assignments, fields and viewer records. Disabling a
component on one page is enough if you simply want to hide a discussion.

For a managed installation, use the backend plugin manager or
`php artisan plugin:remove RatMD.BlogHub` on the backed-up site. Leave
RainLab.Blog installed if the site still serves posts. Check that the post
page loads and no layout still includes `bloghubBase`.
