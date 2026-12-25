<?php

declare(strict_types=1);

namespace Drupal\yse_partitioned_reflist\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_partitioned_reflist.
 */
class YsePartitionedReflistHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_partitioned_reflist') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_partitioned_reflist.split_list']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Partitioned Reflist module splits a list of paragraphs in two, so each part can be shown in a different place on the page. See <a href=":topic">Splitting a list of paragraphs</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
