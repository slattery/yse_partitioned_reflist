<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the template example in the README.
 */
#[Group('yse_partitioned_reflist')]
#[RunTestsInSeparateProcesses]
class TwigTest extends PartitionTestBase {

  /**
   * Tests that the example shows the version of the page being viewed.
   */
  public function testViewFilter(): void {
    $page = $this->createPage(['A', '|', 'B']);
    // Not saved, as in a preview.
    $page->get('field_list')->removeItem(0);

    $build = [
      '#type' => 'inline_template',
      '#template' => "[{{ node.field_list|view({label: 'hidden', type: 'yse_partitioned_reflist_above'}) }}][{{ node.field_list|view({label: 'hidden', type: 'yse_partitioned_reflist_below'}) }}]",
      '#context' => ['node' => $page],
    ];
    $text = preg_replace('/\s+/', '', strip_tags((string) \Drupal::service('renderer')->renderInIsolation($build)));
    $this->assertSame('[][B]', $text);
  }

}
