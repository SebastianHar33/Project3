<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RequestFiles Model
 *
 * @property \App\Model\Table\RequestsTable&\Cake\ORM\Association\BelongsTo $Requests
 *
 * @method \App\Model\Entity\RequestFile newEmptyEntity()
 * @method \App\Model\Entity\RequestFile newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RequestFile> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RequestFile get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RequestFile findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RequestFile patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RequestFile> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RequestFile|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RequestFile saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RequestFile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestFile>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestFile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestFile> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestFile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestFile>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestFile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestFile> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RequestFilesTable extends Table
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

        $this->setTable('request_files');
        $this->setDisplayField('file_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Requests', [
            'foreignKey' => 'request_id',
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
            ->integer('request_id')
            ->notEmptyString('request_id');

        $validator
            ->scalar('file_name')
            ->maxLength('file_name', 255)
            ->requirePresence('file_name', 'create')
            ->notEmptyString('file_name');

        $validator
            ->scalar('file_path')
            ->maxLength('file_path', 255)
            ->requirePresence('file_path', 'create')
            ->notEmptyString('file_path');

        $validator
            ->scalar('mime_type')
            ->maxLength('mime_type', 100)
            ->allowEmptyString('mime_type');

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
        $rules->add($rules->existsIn(['request_id'], 'Requests'), ['errorField' => 'request_id']);

        return $rules;
    }
}
