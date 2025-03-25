<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TargetTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TargetTable Test Case
 */
class TargetTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TargetTable
     */
    protected $Target;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Target',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Target') ? [] : ['className' => TargetTable::class];
        $this->Target = $this->getTableLocator()->get('Target', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Target);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\TargetTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
