<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * BlockedDaysFixture
 */
class BlockedDaysFixture extends TestFixture
{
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
                'user_id' => 1,
                'blocked_on' => '2025-05-11',
                'created' => '2025-05-11 02:27:06',
            ],
        ];
        parent::init();
    }
}
