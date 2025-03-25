<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Target Model
 *
 * @method \App\Model\Entity\Target newEmptyEntity()
 * @method \App\Model\Entity\Target newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Target> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Target get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Target findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Target patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Target> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Target|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Target saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Target>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Target>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Target>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Target> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Target>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Target>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Target>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Target> deleteManyOrFail(iterable $entities, array $options = [])
 */
class TargetTable extends Table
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

        $this->setTable('target');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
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
            ->decimal('target')
            ->requirePresence('target', 'create')
            ->notEmptyString('target');

        $validator
            ->date('month')
            ->requirePresence('month', 'create')
            ->notEmptyDate('month');

        return $validator;
    }
}
