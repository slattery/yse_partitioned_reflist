<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that paragraphs the user can't see do not move the split.
 */
#[Group('yse_partitioned_reflist')]
#[RunTestsInSeparateProcesses]
class UnpublishedTest extends PartitionTestBase {

  /**
   * Tests lists with unpublished paragraphs above or at the partition.
   *
   * @param string[] $list
   *   The paragraphs on the page.
   * @param string[] $above
   *   The paragraphs expected above the partition.
   * @param string[] $below
   *   The paragraphs expected below the partition.
   */
  #[DataProvider('providerLists')]
  public function testParts(array $list, array $above, array $below): void {
    $page = $this->createPage($list);
    $this->assertSame($above, $this->show($page, 'above'));
    $this->assertSame($below, $this->show($page, 'below'));
  }

  /**
   * Provides lists with unpublished paragraphs.
   */
  public static function providerLists(): array {
    return [
      'one above' => [['-A', 'B', '|', 'C', 'D'], ['B'], ['C', 'D']],
      'all above' => [['-A', '-B', '|', 'C', 'D'], [], ['C', 'D']],
      'the partition itself' => [['A', '-|', 'B', 'C'], ['A'], ['B', 'C']],
    ];
  }

  /**
   * Tests that a deleted paragraph does not move the split.
   */
  public function testDeletedParagraph(): void {
    $page = $this->createPage(['A', 'B', '|', 'C', 'D']);
    $page->get('field_list')->first()->get('entity')->getValue()->delete();
    $this->assertSame(['B'], $this->show($page, 'above'));
    $this->assertSame(['C', 'D'], $this->show($page, 'below'));
  }

}
