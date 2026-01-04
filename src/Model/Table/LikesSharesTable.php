<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LikesShares Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Pages
 * @property \Cake\ORM\Association\BelongsTo $Shares
 *
 * @method \App\Model\Entity\LikesShare get($primaryKey, $options = [])
 * @method \App\Model\Entity\LikesShare newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\LikesShare[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LikesShare|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LikesShare patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LikesShare[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\LikesShare findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LikesSharesTable extends Table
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

        $this->setTable('likes_shares');
        $this->setDisplayField('id');
        $this->setPrimaryKey(['id', 'page_id', 'share_id']);

        $this->addBehavior('Timestamp');

        $this->belongsTo('Pages', [
            'foreignKey' => 'page_id',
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
        $rules->add($rules->existsIn(['page_id'], 'Pages'));
        $rules->add($rules->existsIn(['share_id'], 'Shares'));

        return $rules;
    }
}
