<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Job Entity
 *
 * @property int $id
 * @property int|null $agency_id
 * @property int|null $user_id
 * @property string $title
 * @property string|null $type
 * @property string|null $location
 * @property \Cake\I18n\DateTime|null $dateStartTime
 * @property \Cake\I18n\DateTime|null $dateEndTime
 * @property string|null $rate
 * @property string|null $duration
 * @property string|null $status
 * @property string|null $estimate
 * @property string|null $notes
 * @property string|null $paymentStatus
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Client $agency
 */
class Job extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'agency_id' => true,
        'user_id' => true,
        'title' => true,
        'location' => true,
        'dateStartTime' => true,
        'dateEndTime' => true,
        'rate' => true,
        'type' => true,
        'duration' => true,
        'status' => true,
        'estimate' => true,
        'notes' => true,
        'paymentStatus' => true,
        'created' => true,
        'modified' => true,
        'agency' => true,
        'request' => true,
        'request_id' => true,
        'reference' => true,
    ];

    protected array $_virtual = ['is_multiday'];

    protected function _getIsMultiday(): bool
    {
        if ($this->dateStartTime instanceof FrozenTime
         && $this->dateEndTime   instanceof FrozenTime
        ) {
            return $this->dateStartTime->format('Y-m-d')
                !== $this->dateEndTime->format('Y-m-d');
        }
        return false;
    }
}
