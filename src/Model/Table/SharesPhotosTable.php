<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SharesPhotos Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Shares
 *
 * @method \App\Model\Entity\SharesPhoto get($primaryKey, $options = [])
 * @method \App\Model\Entity\SharesPhoto newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SharesPhoto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SharesPhoto|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SharesPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SharesPhoto[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SharesPhoto findOrCreate($search, callable $callback = null, $options = [])
 */
class SharesPhotosTable extends Table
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

        $this->setTable('shares_photos');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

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

        $validator
            ->allowEmpty('photoPatch');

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
        $rules->add($rules->existsIn(['share_id'], 'Shares'));

        return $rules;
    }
}
