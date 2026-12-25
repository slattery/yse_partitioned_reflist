<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\Core\Entity\EntityInterface;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * Base class for tests that display a list of paragraphs with a partition.
 */
abstract class PartitionTestBase extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'entity_reference_revisions',
    'field',
    'file',
    'filter',
    'node',
    'paragraphs',
    'system',
    'text',
    'twig_tweak',
    'user',
    'yse_partitioned_reflist',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('paragraph');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['filter', 'node', 'paragraphs', 'system']);
    // This creates the Partition paragraph type.
    \Drupal::service('config.installer')->installOptionalConfig();

    ParagraphsType::create(['id' => 'text', 'label' => 'Text'])->save();
    FieldStorageConfig::create([
      'entity_type' => 'paragraph',
      'field_name' => 'field_text',
      'type' => 'string',
    ])->save();
    FieldConfig::create([
      'entity_type' => 'paragraph',
      'bundle' => 'text',
      'field_name' => 'field_text',
    ])->save();
    EntityViewDisplay::create([
      'targetEntityType' => 'paragraph',
      'bundle' => 'text',
      'mode' => 'default',
      'status' => TRUE,
    ])->setComponent('field_text', ['type' => 'string', 'label' => 'hidden'])->save();

    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();
    $this->createReferenceField('field_list', 'paragraph');
    $this->setUpCurrentUser([], ['access content']);
  }

  /**
   * Adds an entity reference revisions field to pages.
   */
  protected function createReferenceField(string $name, string $target_type): void {
    FieldStorageConfig::create([
      'entity_type' => 'node',
      'field_name' => $name,
      'type' => 'entity_reference_revisions',
      'cardinality' => -1,
      'settings' => ['target_type' => $target_type],
    ])->save();
    FieldConfig::create([
      'entity_type' => 'node',
      'bundle' => 'page',
      'field_name' => $name,
    ])->save();
  }

  /**
   * Creates a page with a list of paragraphs.
   *
   * @param string[] $list
   *   The texts of the paragraphs. '|' adds a partition, and a text that starts
   *   with '-' adds an unpublished paragraph.
   */
  protected function createPage(array $list): NodeInterface {
    $paragraphs = [];
    foreach ($list as $text) {
      $published = !str_starts_with($text, '-');
      $text = ltrim($text, '-');
      $paragraphs[] = Paragraph::create([
        'type' => $text === '|' ? 'partition' : 'text',
        'status' => $published,
      ] + ($text === '|' ? [] : ['field_text' => $text]));
    }
    $page = Node::create([
      'type' => 'page',
      'title' => 'Page',
      'field_list' => $paragraphs,
    ]);
    $page->save();
    return $page;
  }

  /**
   * Displays one part of a list with drupal_field(), as the README describes.
   *
   * @return string[]
   *   The texts of the displayed paragraphs, with '|' for a partition.
   */
  protected function show(EntityInterface $page, string $part): array {
    // Start from stored data, as a new request does.
    foreach (['node', 'paragraph'] as $type) {
      \Drupal::entityTypeManager()->getStorage($type)->resetCache();
    }
    $build = [
      '#type' => 'inline_template',
      '#template' => "{{ drupal_field('field_list', 'node', id, {label: 'hidden', type: type}) }}",
      '#context' => [
        'id' => $page->id(),
        'type' => 'yse_partitioned_reflist_' . $part,
      ],
    ];
    $this->render($build);
    $shown = [];
    foreach ($this->xpath('//div[contains(@class, "paragraph--type--")]') as $element) {
      $partition = str_contains((string) $element['class'], 'paragraph--type--partition');
      $shown[] = $partition ? '|' : trim(strip_tags((string) $element->asXML()), " \n\r\t");
    }
    return $shown;
  }

}
