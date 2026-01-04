<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FeedsControls Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Feeds
 *
 * @method \App\Model\Entity\FeedsControl get($primaryKey, $options = [])
 * @method \App\Model\Entity\FeedsControl newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\FeedsControl[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FeedsControl|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\FeedsControl patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FeedsControl[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\FeedsControl findOrCreate($search, callable $callback = null, $options = [])
 */
class FeedsControlsTable extends Table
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

        $this->setTable('feeds_controls');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Feeds', [
            'foreignKey' => 'feed_id',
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
        $rules->add($rules->existsIn(['feed_id'], 'Feeds'));

        return $rules;
    }
}
