<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests which paragraphs the two formatters show.
 */
#[Group('yse_partitioned_reflist')]
#[RunTestsInSeparateProcesses]
class FormatterTest extends PartitionTestBase {

  /**
   * Tests the parts above and below the partition.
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
   * Provides lists of paragraphs.
   */
  public static function providerLists(): array {
    return [
      'partition in the middle' => [['A', 'B', '|', 'C', 'D'], ['A', 'B'], ['C', 'D']],
      'partition first' => [['|', 'A', 'B'], [], ['A', 'B']],
      'partition last' => [['A', 'B', '|'], ['A', 'B'], []],
      'no partition' => [['A', 'B'], [], ['A', 'B']],
      'only a partition' => [['|'], [], []],
      'empty list' => [[], [], []],
      'only the first partition splits' => [['A', '|', 'B', '|', 'C'], ['A'], ['B', '|', 'C']],
      'unpublished below' => [['A', '|', '-B', 'C'], ['A'], ['C']],
    ];
  }

}
