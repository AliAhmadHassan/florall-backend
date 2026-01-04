<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * InformationTypes Model
 *
 * @method \App\Model\Entity\InformationType get($primaryKey, $options = [])
 * @method \App\Model\Entity\InformationType newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\InformationType[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\InformationType|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\InformationType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\InformationType[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\InformationType findOrCreate($search, callable $callback = null, $options = [])
 */
class InformationTypesTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('information_types');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->allowEmpty('name');

        return $validator;
    }
}
