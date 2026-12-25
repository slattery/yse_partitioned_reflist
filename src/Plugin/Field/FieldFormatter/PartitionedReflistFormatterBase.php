<?php

declare(strict_types=1);

namespace Drupal\yse_partitioned_reflist\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\EntityReferenceFieldItemListInterface;
use Drupal\entity_reference_revisions\Plugin\Field\FieldFormatter\EntityReferenceRevisionsEntityFormatter;

/**
 * Base class for formatters that show one part of a list with a partition.
 */
abstract class PartitionedReflistFormatterBase extends EntityReferenceRevisionsEntityFormatter {

  /**
   * The paragraph type that splits a list.
   */
  protected const PARTITION = 'partition';

  /**
   * Finds the first partition in a list.
   *
   * This looks at all entities, including those the user can't see, so everyone
   * gets the same split.
   *
   * @param \Drupal\Core\Field\EntityReferenceFieldItemListInterface $items
   *   The list.
   *
   * @return int|null
   *   The delta of the partition, or NULL if the list has none.
   */
  protected function getPartitionDelta(EntityReferenceFieldItemListInterface $items): ?int {
    foreach ($items->referencedEntities() as $delta => $entity) {
      if ($entity->bundle() === self::PARTITION) {
        return $delta;
      }
    }
    return NULL;
  }

}
