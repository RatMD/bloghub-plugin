---
description: Choose a metadata control and read its saved value in a BlogHub post template.
---

# Field types

The **Custom Meta Fields** editor offers 20 types. Choose the type in the
dropdown and enter its options as YAML. In `theme.yaml` include the type
under `ratmd.bloghub.post` as well. See [Custom post fields](../guide/fields.md)
for the merge order and two complete group examples.

Field keys are storage keys. Choose `standfirst` once and rename its label
as often as your editorial team likes. Changing a key or type does not
convert existing values.

For the YAML options available on each control, see OctoberCMS form fields
([OCv3](https://docs.octobercms.com/3.x/element/form-fields.html) · [OCv4](https://docs.octobercms.com/4.x/element/form-fields.html)).

## Single values

Read `post.bloghub.meta.standfirst` for a field called `standfirst`.
These are typical shapes. The underlying widget and its options determine
the saved format. An absent value can be null.

| Type | Example | Template value |
| --- | --- | --- |
| `text` | Standfirst | Single line of text |
| `textarea` | Photo caption | Plain text with line breaks |
| `number` | Issue number | Numeric value or numeric string |
| `email` | Public contact | Address as text |
| `password` (deprecated) | Masked input | Leaving it blank preserves the previous value. |
| `datepicker` | Event date | Date or time value according to `mode` |
| `colorpicker` | Section colour | Colour string |
| `mediafinder` | Alternate cover | Media path in single-file mode |
| `codeeditor` | Code sample | Source text |
| `markdown` | Editorial note | Markdown source |
| `richeditor` | Formatted introduction | HTML |

::: warning Password fields
The input masks typing, but metadata is stored without encryption and can
be read in Twig. Never use these fields for credentials. Entering a new
value replaces the old one. Leaving the input blank does not erase it.
:::

Escape plain text when rendering it. Apply the media filter to a media path
and guard an empty field before building an image URL.

```twig
{% set cover = post.bloghub.meta.cover|default('') %}
{% if cover %}
    <img src="{{ cover|media }}" alt="{{ post.title|e('html_attr') }}">
{% endif %}
```

## Choices and groups

| Type | Example | Template value |
| --- | --- | --- |
| `dropdown` | Article layout | Selected key |
| `radio` | Edition | Selected key |
| `balloon-selector` | Size | Selected key |
| `checkbox` | Sponsor credit | On or off |
| `switch` | Featured flag | On or off |
| `checkboxlist` | Distribution channels | List of selected keys |
| `taglist` | Search keywords | List with `mode: array`, text with `mode: string` |
| `nestedform` | Photo credit | One group of named values |
| `repeater` | Downloads | Ordered list of groups |

For a dropdown named `edition`, enter this configuration in the backend.

```yaml
label: Edition
options:
    morning: Morning paper
    evening: Evening paper
default: morning
```

The default applies when creating a post. Existing values, including zero
and an intentionally empty text field, take precedence.

A `taglist` without predefined options accepts free text by default.
Use `mode: array` for a list or `mode: string` for a delimited string.
Set `customTags: false` and provide `options` for a fixed vocabulary.

Compare `post.bloghub.meta.edition` with `evening`. Translating the visible
label will leave that comparison intact. A tag list stores field values.
Use the post's **Tags** control to create links to BlogHub tag archives.

For the full configuration of grouped fields, see the OctoberCMS documentation.

- **Repeater** for a variable number of rows ([OCv3](https://docs.octobercms.com/3.x/element/form/widget-repeater.html) · [OCv4](https://docs.octobercms.com/4.x/element/form/widget-repeater.html)).
- **Nested Form** for one group of fields ([OCv3](https://docs.octobercms.com/3.x/element/form/widget-nestedform.html) · [OCv4](https://docs.octobercms.com/4.x/element/form/widget-nestedform.html)).
