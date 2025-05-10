<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BlockedDays Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\BlockedDay newEmptyEntity()
 * @method \App\Model\Entity\BlockedDay newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\BlockedDay> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BlockedDay get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\BlockedDay findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\BlockedDay patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\BlockedDay> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\BlockedDay|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\BlockedDay saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\BlockedDay>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\BlockedDay>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\BlockedDay>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\BlockedDay> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\BlockedDay>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\BlockedDay>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\BlockedDay>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\BlockedDay> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BlockedDaysTable extends Table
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

        $this->setTable('blocked_days');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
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
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->date('blocked_on')
            ->requirePresence('blocked_on', 'create')
            ->notEmptyDate('blocked_on');

        return $validator;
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
        $rules->add($rules->isUnique(['user_id', 'blocked_on']), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
