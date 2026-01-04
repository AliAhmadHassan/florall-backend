<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Publicities Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Pages
 * @property \Cake\ORM\Association\HasMany $PublicitiesAdverts
 * @property \Cake\ORM\Association\BelongsToMany $Feeds
 * @property \Cake\ORM\Association\BelongsToMany $Shares
 * @property \Cake\ORM\Association\BelongsToMany $Stories
 *
 * @method \App\Model\Entity\Publicity get($primaryKey, $options = [])
 * @method \App\Model\Entity\Publicity newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Publicity[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Publicity|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Publicity patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Publicity[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Publicity findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PublicitiesTable extends Table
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

        $this->setTable('publicities');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Pages', [
            'foreignKey' => 'business_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('PublicitiesAdverts', [
            'foreignKey' => 'publicity_id'
        ]);
        $this->belongsToMany('Feeds', [
            'foreignKey' => 'publicity_id',
            'targetForeignKey' => 'feed_id',
            'joinTable' => 'publicities_feeds'
        ]);
        $this->belongsToMany('Shares', [
            'foreignKey' => 'publicity_id',
            'targetForeignKey' => 'share_id',
            'joinTable' => 'publicities_shares'
        ]);
        $this->belongsToMany('Stories', [
            'foreignKey' => 'publicity_id',
            'targetForeignKey' => 'story_id',
            'joinTable' => 'publicities_stories'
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
            ->dateTime('publicity_start')
            ->allowEmpty('publicity_start');

        $validator
            ->dateTime('publicity_end')
            ->allowEmpty('publicity_end');

        $validator
            ->decimal('quota')
            ->allowEmpty('quota');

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
        $rules->add($rules->existsIn(['business_id'], 'Pages'));

        return $rules;
    }
}
