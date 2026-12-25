<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_partitioned_reflist\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\paragraphs\Entity\ParagraphsType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_partitioned_reflist')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that the Partition type is added, and kept after uninstalling.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_partitioned_reflist']);
    $this->assertSame('Partition', ParagraphsType::load('partition')?->label());

    \Drupal::service('module_installer')->uninstall(['yse_partitioned_reflist']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('yse_partitioned_reflist'));
    $this->assertNotNull(ParagraphsType::load('partition'));

    // The type that is still there does not block installing again.
    \Drupal::service('module_installer')->install(['yse_partitioned_reflist']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('yse_partitioned_reflist'));
  }

}
