<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Request Entity
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property \Cake\I18n\DateTime $date
 * @property string $status
 * @property string $mode
 * @property string $duration
 * @property string $notes
 * @property string $reference
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class Request extends Entity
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
        '*' => true,
        'id' => false,
        'name' => true,
        'email' => true,
        'phone' => true,
        'date' => true,
        'status' => true,
        'mode' => true,
        'duration' => true,
        'notes' => true,
        'reference' => true,
        'created' => true,
        'modified' => true,
        'attachment' => true,

    ];
}
