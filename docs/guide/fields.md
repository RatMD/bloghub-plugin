---
description: Add a subtitle to the post editor and override field settings in a child theme.
---

# Custom post fields

Give editors a place to write a subtitle and show it under the headline
only when it has a value. Older posts can keep their single headline.

Choose where to define the field. Use the **theme** if the subtitle belongs
to one design, or the [backend](#share-a-field-across-themes) if several
themes share it. Both approaches use the same Twig expression.

## Add a field to a theme

Merge this section into the active theme's `theme.yaml`. If `ratmd.bloghub`
already exists, add the field to its existing `post` map.

```yaml
ratmd.bloghub:
    post:
        subtitle:
            label: Subtitle
            type: text
            tab: Editorial
            span: full
            comment: One sentence to follow the headline.
```

## Display the subtitle

1. Open a post, enter a subtitle on the **Editorial** tab and save it.
2. In your single-post template, place this block just below the headline.

```twig
{% set subtitle = post.bloghub.meta.subtitle|default('') %}
{% if subtitle %}
    <p class="lead">{{ subtitle }}</p>
{% endif %}
```

Compare that article with one that has no subtitle. The second should have
no empty paragraph. You can rename the label in the editor, but keep the
key `subtitle`. Renaming a key leaves existing values under the old name.

## Share a field across themes

In **Settings → Blog → Custom Meta Fields**, add a field to the
repeater. Enter `subtitle` as the name and select `text` as the type. The
configuration box accepts the field options directly.

```yaml
label: Subtitle
tab: Editorial
span: full
```

Choose the type in the dropdown. Enter at least one YAML key and value,
such as `label: Subtitle`. BlogHub checks the configuration when you save.
The post editor skips malformed entries from earlier installations.
A missing label defaults to the field name. Fields without a tab appear
under **Metadata**. RainLab.Blog 2.x shows these tabs alongside **Edit**
and **Categories**.

## Repeat a group of fields

Use a **Repeater** when editors decide how many rows to add. For a single
set of related values, [use a nested form](#group-fields-without-repeating-them).

For a list of downloads, add a field named `downloads`, choose **Repeater**
and paste the following into the configuration box.

```yaml
label: Downloads
tab: Attachments
prompt: Add download
form:
    fields:
        title:
            label: Title
            type: text
        url:
            label: Download URL
            type: text
```

Save the settings and open a post. Add two downloads on the **Attachments**
tab, save the post and reopen it. Each row keeps its own title and URL.
Use trusted HTTPS links for the files.

```twig
{% for file in post.bloghub.meta.downloads|default([]) %}
    {% if file.url starts with 'https://' %}
        <a href="{{ file.url|e('html_attr') }}">{{ file.title|e }}</a>
    {% endif %}
{% endfor %}
```

Removing the last row can leave a null value. The default empty list keeps
the loop quiet, as any well-behaved empty list should.

## Group fields without repeating them

For a single photo credit, choose **Nested Form** and name the field
`credit`. Use the same `form.fields` structure, this time without a prompt.

```yaml
label: Photo credit
form:
    fields:
        photographer:
            label: Photographer
            type: text
        agency:
            label: Agency
            type: text
```

Use `post.bloghub.meta.credit.photographer` directly. A nested form stores
one group, so there is no loop. When defining either field in `theme.yaml`,
add `type: repeater` or `type: nestedform` alongside the field's label.

## Override one option in a child theme

For instructions on creating a child theme, see OctoberCMS child themes
([OCv3](https://docs.octobercms.com/3.x/cms/themes/child-themes.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/child-themes.html)).

BlogHub merges field options in this order.

1. Global fields from the backend.
2. The parent theme's `ratmd.bloghub.post` section.
3. The active theme's section.

The last value wins for each option. To change only the label, put this in
the child theme.

```yaml
ratmd.bloghub:
    post:
        subtitle:
            label: Standfirst
```

The type, tab and width still come from the earlier definition. For dropdowns,
remember that nested options also merge. Leaving an option out of the child
theme does not remove it.

If you switch themes, a saved choice missing from the new theme's static
options remains available on that post under its original key. Select a
replacement and save when you are ready to change it.

Explore all 20 [field types and their Twig values](../reference/fields.md)
or see how [NewsHub](https://github.com/RatMD/newshub-theme) uses them.
