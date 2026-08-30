# Translating the configuration form

ClientConfig can display setting labels, setting descriptions, group titles,
group descriptions and selectbox labels in the manager user's language. The
language of the selected website context does not change these translations.

## Configure a lexicon

Create a MODX namespace, for example `website`, and add lexicon files for the
languages your editors use. With the namespace path
`{core_path}components/website/`, an example file is
`core/components/website/lexicon/en/settings.inc.php`:

```php
<?php
$_lang['website.appearance'] = 'Appearance';
$_lang['website.appearance.desc'] = 'Change the site appearance.';
$_lang['website.font'] = 'Font style';
$_lang['website.font.desc'] = 'Choose the font style.';
$_lang['website.font.normal'] = 'Normal';
$_lang['website.font.italic'] = 'Italic';
```

Create a corresponding `lexicon/de/settings.inc.php` with the same keys and
German text (for example `Kursiv` for `website.font.italic`). Add
`website:settings` to the `clientconfig.lexicon_topics` system setting. Multiple
topics are comma-separated, for example `website:default,website:settings`.
A topic without a namespace loads from `core`. Topics always load in the
manager's language, even if a language prefix was supplied.

MODX's normal lexicon fallback applies. If a key still cannot be found, its
original reference remains visible rather than becoming an empty label. Clear
the MODX cache after creating or updating lexicon files.

## Reference the entries

Use `%website.font` or `[[%website.font]]` as the **entire** setting label.
Use the same syntax for a description, group title or group description.
For example, a group can have label `%website.appearance` and description
`%website.appearance.desc`.

These are explicit ClientConfig references, not arbitrary MODX tag processing.
Inline tags, properties and output filters are not evaluated by this feature.
Plain text and bare keys such as `website.font` remain literal. Already loaded
topics work too, for example `[[%clientconfig.label]]`.

For a selectbox, put the reference on the label side:

```text
%website.font.normal==normal||%website.font.italic==italic
```

The displayed labels change with the editor's language, but the values saved
are always `normal` and `italic`. Without `==value`, the original option text
remains the submitted value, even if its display label is translated. Prefer
explicit values for translated choices.

You do not need **Process tags in options** for these references. If you enable
it for a dynamic option source, existing MODX tag processing runs first. Use
`%key` in that source's output so ClientConfig translates labels after splitting
the options. Native `[[%key]]` tags processed by MODX in this mode may introduce
`||` or `==` delimiters before ClientConfig receives the options.

Translations affect only the client-facing form and its required-field errors.
The admin grids/edit dialogs and imports/exports retain the original references;
setting keys, values and defaults are never translated by this feature.
