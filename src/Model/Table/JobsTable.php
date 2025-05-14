<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Cake\I18n\DateTime;
use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use ArrayObject;
use Cake\I18n\FrozenTime;

/**
 * Jobs Model
 *
 * @property \App\Model\Table\ClientsTable&\Cake\ORM\Association\BelongsTo $Clients
 *
 * @method \App\Model\Entity\Job newEmptyEntity()
 * @method \App\Model\Entity\Job newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Job> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Job get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Job findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Job patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Job> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Job|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Job saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Job>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Job>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Job>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Job> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Job>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Job>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Job>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Job> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class JobsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('jobs');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Clients', [
            'foreignKey' => 'agency_id',
        ]);
        $this->belongsTo('BlockedDays', [
            'foreignKey' => 'user_id'
        ]);
        $this->belongsTo('Requests');
        $this->hasMany('RequestFiles', [
            'foreignKey' => 'request_id',
            'bindingKey' => 'request_id',
            'className' => 'RequestFiles',
            'dependent' => false,
        ]);


    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('agency_id')
            ->allowEmptyString('agency_id');

        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('location')
            ->maxLength('location', 255)
            ->allowEmptyString('location');

        $validator
            ->dateTime('dateStartTime')
            ->allowEmptyDateTime('dateStartTime');

        $validator
            ->dateTime('dateEndTime')
            ->allowEmptyDateTime('dateEndTime');

        $validator
            ->decimal('rate')
            ->numeric('rate', 'Pay rate must be a number.')
            ->greaterThanOrEqual('rate', 0, 'Pay rate must be 0 or more.')
            ->lessThanOrEqual('rate', 9999, 'Rate must be under $9999.')
            ->allowEmptyString('rate');

        $validator
            ->decimal('duration')
            ->numeric('duration', 'Duration must be a number.')
            ->lessThanOrEqual('duration', 12, 'Duration cannot exceed 12 hours.')
            ->allowEmptyString('duration');

        $validator
            ->scalar('status')
            ->maxLength('status', 64)
            ->allowEmptyString('status');

        $validator
            ->decimal('estimate')
            ->allowEmptyString('estimate');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->scalar('reference')
            ->allowEmptyString('reference');

        $validator
            ->scalar('paymentStatus')
            ->maxLength('paymentStatus', 64)
            ->allowEmptyString('paymentStatus');

        return $validator;
    }

    /**
     * beforeSave callback: fill in or recalc dateEndTime/duration.
     */
    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        // 1) If no endTime provided, but we have start + duration, auto-fill it
        if (empty($entity->dateEndTime)
            && $entity->dateStartTime
            && $entity->duration
        ) {
            $start = new FrozenTime($entity->dateStartTime);

            // split duration into integer hours + minutes
            $totalHours = (float)$entity->duration;
            $hours = (int)floor($totalHours);
            $minutes = (int)round(($totalHours - $hours) * 60);

            // chain addHours() then addMinutes()
            $entity->dateEndTime = $start
                ->addHours($hours)
                ->addMinutes($minutes);
        }

        // 2) If user did enter endTime, recalc duration (in hours)
        if ($entity->dateEndTime && $entity->dateStartTime) {
            $start = new FrozenTime($entity->dateStartTime);
            $end   = new FrozenTime($entity->dateEndTime);
            $diff  = $end->diff($start);

            // days → hours, plus hours, plus minutes/60
            $hours = $diff->days * 24 + $diff->h + ($diff->i / 60);
            $entity->duration = $hours;
        }

        return true;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['agency_id'], 'Clients'), [
            'errorField' => 'agency_id'
        ]);

        // new: reject any job whose start date is blocked
        $rules->add(function (EntityInterface $entity, $options) {
            if (empty($entity->dateStartTime) || empty($entity->user_id)) {
                return true;
            }
            $blockedDays = TableRegistry::getTableLocator()
                ->get('BlockedDays');
            return !$blockedDays->exists([
                'user_id'    => $entity->user_id,
                'blocked_on' => $entity->dateStartTime->format('Y-m-d')
            ]);
        }, 'notOnBlockedDay', [
            'errorField' => 'dateStartTime',
            'message'    => 'That day is marked unavailable.'
        ]);

        return $rules;
    }
}
