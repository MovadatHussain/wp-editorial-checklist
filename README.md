# editorial-checklist

Show editors a publication checklist beside the post editor.

## Install and try

Copy this repository into `wp-content/plugins/wp-editorial-checklist` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Open a saved post in the editor. The sidebar reports whether the saved version has a title, excerpt and featured image. Save changes to refresh the results.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-editorial-checklist
wp eval-file wp-content/plugins/wp-editorial-checklist/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
