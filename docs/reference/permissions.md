---
description: Assign BlogHub permissions for reviewing comments, managing tags and configuring settings.
---

# Permissions

## Editorial roles

All permissions in this table start with `ratmd.bloghub.`. For example,
give a reviewer `ratmd.bloghub.comments` and
`ratmd.bloghub.comments.moderate_comments` to open the queue and act on
submissions. Grant deletion separately.

| Suffix | Access |
| --- | --- |
| `comments` | Open the comment manager. |
| `comments.access_comments_settings` | Change discussion settings on individual posts. |
| `comments.moderate_comments` | Review and change comment status. |
| `comments.delete_comments` | Delete comments. |
| `tags` | Manage and assign tags. |
| `tags.promoted` | Promote tags. |

## Settings and reports

Both [settings pages](./backend.md) require `rainlab.blog.manage_settings`.
The [dashboard widgets](./dashboard.md) register `rainlab.blog.access_other_posts`.
The comments widget also lists `ratmd.bloghub.comments`. Access to the
widget alone does not grant moderation rights.

For how roles and individual permissions combine, see OctoberCMS permissions
([OCv3](https://docs.octobercms.com/3.x/extend/backend/permissions.html) · [OCv4](https://docs.octobercms.com/4.x/extend/backend/permissions.html)).

## Check a reviewer account

Sign in with a non-administrator account. Check that the reviewer can
open the queue and approve a pending reply. If deletion is outside their
role, check that they cannot delete it. Frontend member accounts and
guest posting rules are separate from backend permissions.
