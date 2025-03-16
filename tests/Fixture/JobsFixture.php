<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * JobsFixture
 */
class JobsFixture extends TestFixture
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
                'agency_id' => 1,
                'title' => 'Lorem ipsum dolor sit amet',
                'type' => 'Lorem ipsum dolor sit amet',
                'location' => 'Lorem ipsum dolor sit amet',
                'dateStartTime' => '2025-03-15 07:00:08',
                'dateEndTime' => '2025-03-15 07:00:08',
                'rate' => 1.5,
                'duration' => 1.5,
                'status' => 'Lorem ipsum dolor sit amet',
                'estimate' => 1.5,
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'paymentStatus' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-03-15 07:00:08',
                'modified' => '2025-03-15 07:00:08',
            ],
        ];
        parent::init();
    }
}
