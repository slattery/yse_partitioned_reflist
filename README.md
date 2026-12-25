# YSE Partitioned Reflist

## Introduction

This module splits a list of paragraphs in two, so each part can be shown in a
different place on the same page, such as above and below the fold. Editors
choose where the list splits by adding a *Partition* paragraph to it.

It provides:

- A paragraph type, *Partition*. It has no content and only marks the split.
- Two field formatters: *Rendered above list partition*
  (`yse_partitioned_reflist_above`) and *Rendered below list partition*
  (`yse_partitioned_reflist_below`).

## Requirements

- Drupal 11.5 or later
- PHP 8.3 or later
- [Paragraphs](https://www.drupal.org/project/paragraphs) 1.23 or later
- [Twig Tweak](https://www.drupal.org/project/twig_tweak) 3.4 or later

Sites on Drupal 10 should stay on version 1.0.1.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/yse_partitioned_reflist:^3.0
drush pm:install yse_partitioned_reflist
```

Uninstalling the module keeps the *Partition* paragraph type.

### Updating from version 1

Check pages that have unpublished or deleted paragraphs in a split list. Those
paragraphs used to move the split, so visitors missed paragraphs in the lower
part, or saw some in the upper part that belong below. The list now always
splits at the partition.

## Configuration

1. Edit the paragraphs field of the content type, and allow the *Partition*
   paragraph type.
2. In the theme's template for the content type, show the field once with each
   formatter:

```twig
{{ node.field_example|view({
  label: 'hidden',
  type: 'yse_partitioned_reflist_above',
}) }}

{# Other content. #}

{{ node.field_example|view({
  label: 'hidden',
  type: 'yse_partitioned_reflist_below',
}) }}
```

To use a view mode other than the default for the paragraphs, add
`settings: {view_mode: 'teaser'}`.

Twig Tweak's `drupal_field()` works too, and existing templates that use it do
not need to change. It always loads the current version of the page, so previews
and older revisions show the wrong list:

```twig
{{ drupal_field('field_example', 'node', node.id, {
  label: 'hidden',
  type: 'yse_partitioned_reflist_above',
}) }}
```

How a list splits:

| List | Upper part | Lower part |
|---|---|---|
| One partition | Paragraphs before it | Paragraphs after it |
| No partition | Nothing | All paragraphs |
| Several partitions | Paragraphs before the first | All after the first |

- With several partitions, the others are shown as empty paragraphs in the
  lower part.
- An unpublished partition still splits the list.

With the core Help module installed, see also
`/admin/help/topic/yse_partitioned_reflist.split_list`.

## Maintainers

- [slattery](https://github.com/slattery)
