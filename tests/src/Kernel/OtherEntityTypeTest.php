<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use Drupal\entity_test\Entity\EntityTestRev;
use Drupal\node\Entity\Node;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests fields that refer to something other than paragraphs.
 */
#[Group('yse_partitioned_reflist')]
#[RunTestsInSeparateProcesses]
class OtherEntityTypeTest extends PartitionTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['entity_test'];

  /**
   * Tests that such a field has no partition, and does not cause an error.
   */
  public function testNoPartition(): void {
    $this->installEntitySchema('entity_test_rev');
    $this->setUpCurrentUser([], ['access content', 'view test entity']);
    $this->createReferenceField('field_other', 'entity_test_rev');
    $entity = EntityTestRev::create(['name' => 'Other']);
    $entity->save();
    $page = Node::create(['type' => 'page', 'title' => 'Page', 'field_other' => [$entity]]);
    $page->save();

    $view = fn (string $part): array => $page->get('field_other')->view(['type' => 'yse_partitioned_reflist_' . $part]);
    $this->assertArrayNotHasKey(0, $view('above'));
    $this->assertSame($entity->id(), $view('below')[0]['#entity_test_rev']->id());
  }

}
