<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Shares Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Pages
 * @property \Cake\ORM\Association\BelongsTo $EventTypes
 * @property \Cake\ORM\Association\BelongsTo $SubCategories
 * @property \Cake\ORM\Association\HasMany $Flowers
 * @property \Cake\ORM\Association\HasMany $LikesShares
 * @property \Cake\ORM\Association\HasMany $SharesPhotos
 * @property \Cake\ORM\Association\BelongsToMany $Publicities
 * @property \Cake\ORM\Association\BelongsToMany $Cities
 *
 * @method \App\Model\Entity\Share get($primaryKey, $options = [])
 * @method \App\Model\Entity\Share newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Share[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Share|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Share patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Share[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Share findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SharesTable extends Table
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

        $this->setTable('shares');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Pages', [
            'foreignKey' => 'page_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('EventTypes', [
            'foreignKey' => 'eventType_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('SubCategories', [
            'foreignKey' => 'subCategory_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('Flowers', [
            'foreignKey' => 'share_id'
        ]);
        $this->hasMany('LikesShares', [
            'foreignKey' => 'share_id'
        ]);
        $this->hasMany('SharesPhotos', [
            'foreignKey' => 'share_id'
        ]);
        $this->belongsToMany('Publicities', [
            'foreignKey' => 'share_id',
            'targetForeignKey' => 'publicity_id',
            'joinTable' => 'publicities_shares'
        ]);
        $this->belongsToMany('Cities', [
            'foreignKey' => 'share_id',
            'targetForeignKey' => 'city_id',
            'joinTable' => 'shares_cities'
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
            ->allowEmpty('description');

        $validator
            ->allowEmpty('address');

        $validator
            ->allowEmpty('event_name');

        $validator
            ->allowEmpty('activity_area');

        $validator
            ->decimal('spend_from')
            ->allowEmpty('spend_from');

        $validator
            ->decimal('spend_to')
            ->allowEmpty('spend_to');

        $validator
            ->boolean('donate')
            ->allowEmpty('donate');

        $validator
            ->boolean('lend')
            ->allowEmpty('lend');

        $validator
            ->boolean('active')
            ->allowEmpty('active');

        $validator
            ->allowEmpty('dt_s');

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
        $rules->add($rules->existsIn(['eventType_id'], 'EventTypes'));
        $rules->add($rules->existsIn(['subCategory_id'], 'SubCategories'));

        return $rules;
    }
}
