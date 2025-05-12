<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BlockedDaysTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BlockedDaysTable Test Case
 */
class BlockedDaysTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\BlockedDaysTable
     */
    protected $BlockedDays;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.BlockedDays',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('BlockedDays') ? [] : ['className' => BlockedDaysTable::class];
        $this->BlockedDays = $this->getTableLocator()->get('BlockedDays', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->BlockedDays);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\BlockedDaysTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\BlockedDaysTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
