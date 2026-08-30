# Manager translation regression checks

```sh
php tests/manager-translations.php
node tests/manager-translations.js
```

The PHP checks run the actual ClientConfig service, home controller and save
processor against small MODX infrastructure fixtures. They cover two resolved
manager languages, custom topic loading, missing/literal labels, group and
setting text, option delimiters, unchanged configuration records, dynamic
options, and required-field validation/saving. The JavaScript checks run the
actual manager form builder with ExtJS infrastructure fixtures to verify its
display labels and submitted values.

These are standalone regression checks, not a full MODX installation test.
For integration testing on MODX 2 and 3:

1. Follow `core/components/clientconfig/docs/translations.md` to add English
   and German entries and a translated group and selectbox.
2. Open the configuration form as English and German manager users. Confirm
   that group and setting labels/descriptions use each user's language.
3. Enable context-aware mode and select a website context with a different
   language. The form labels should still use the manager user's language.
4. Save each choice, reload, and check that the same stored value is selected
   in both languages. Leave a required field empty to inspect its error label.
5. Reopen the admin edit dialogs and export the configuration. References,
   raw option definitions and defaults should be unchanged.
6. Check a literal-only group and selectbox, an unknown lexicon key, and a
   dynamic option source returning `%key==value` with tag processing enabled.
