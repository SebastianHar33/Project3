<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TargetFixture
 */
class TargetFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'target';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'target' => 1.5,
                'month' => '2025-03-24',
            ],
        ];
        parent::init();
    }
}
