<?php

declare(strict_types=1);

namespace Drupal\yse_partitioned_reflist\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\EntityReferenceFieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Shows the entities above the partition, or nothing if there is none.
 */
#[FieldFormatter(
  id: 'yse_partitioned_reflist_above',
  label: new TranslatableMarkup('Rendered above list partition'),
  description: new TranslatableMarkup('Filter and display the referenced entities above the partition.'),
  field_types: ['entity_reference_revisions'],
)]
class YsePartitionedReflistAboveFormatter extends PartitionedReflistFormatterBase {

  /**
   * {@inheritdoc}
   */
  public function getEntitiesToView(EntityReferenceFieldItemListInterface $items, $langcode): array {
    $entities = parent::getEntitiesToView($items, $langcode);
    $partition = $this->getPartitionDelta($items);
    if ($partition === NULL) {
      return [];
    }
    // Compare deltas, not positions: $entities has gaps where the user can't
    // see an entity.
    return array_values(array_filter($entities, fn (int $delta): bool => $delta < $partition, ARRAY_FILTER_USE_KEY));
  }

}
