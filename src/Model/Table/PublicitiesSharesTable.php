<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PublicitiesShares Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Publicities
 * @property \Cake\ORM\Association\BelongsTo $Shares
 *
 * @method \App\Model\Entity\PublicitiesShare get($primaryKey, $options = [])
 * @method \App\Model\Entity\PublicitiesShare newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\PublicitiesShare[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesShare|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PublicitiesShare patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesShare[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesShare findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PublicitiesSharesTable extends Table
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

        $this->setTable('publicities_shares');
        $this->setDisplayField('id');
        $this->setPrimaryKey(['id', 'publicity_id', 'share_id']);

        $this->addBehavior('Timestamp');

        $this->belongsTo('Publicities', [
            'foreignKey' => 'publicity_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Shares', [
            'foreignKey' => 'share_id',
            'joinType' => 'INNER'
        ]);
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

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['publicity_id'], 'Publicities'));
        $rules->add($rules->existsIn(['share_id'], 'Shares'));

        return $rules;
    }
}
