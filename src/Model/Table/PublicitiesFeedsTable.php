<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PublicitiesFeeds Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Publicities
 * @property \Cake\ORM\Association\BelongsTo $Feeds
 *
 * @method \App\Model\Entity\PublicitiesFeed get($primaryKey, $options = [])
 * @method \App\Model\Entity\PublicitiesFeed newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\PublicitiesFeed[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesFeed|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PublicitiesFeed patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesFeed[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\PublicitiesFeed findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PublicitiesFeedsTable extends Table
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

        $this->setTable('publicities_feeds');
        $this->setDisplayField('id');
        $this->setPrimaryKey(['id', 'publicity_id', 'feed_id']);

        $this->addBehavior('Timestamp');

        $this->belongsTo('Publicities', [
            'foreignKey' => 'publicity_id',
            'joinType' => 'INNER'
        ]);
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
        $rules->add($rules->existsIn(['publicity_id'], 'Publicities'));
        $rules->add($rules->existsIn(['feed_id'], 'Feeds'));

        return $rules;
    }
}
