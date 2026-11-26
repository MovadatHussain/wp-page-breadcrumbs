# page-breadcrumbs

Display a linked trail for hierarchical WordPress pages.

## Install and try

Copy this repository into `wp-content/plugins/wp-page-breadcrumbs` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Add [page_trail] to a page or its template. The trail lists visible ancestors from the top down and marks the current page for screen readers.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-page-breadcrumbs
wp eval-file wp-content/plugins/wp-page-breadcrumbs/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
