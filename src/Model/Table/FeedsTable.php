<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Feeds Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Pages
 * @property \Cake\ORM\Association\HasMany $CommentsFeeds
 * @property \Cake\ORM\Association\HasMany $Complaints
 * @property \Cake\ORM\Association\HasMany $FeedsControls
 * @property \Cake\ORM\Association\HasMany $FeedsFourDays
 * @property \Cake\ORM\Association\HasMany $FeedsThreeDays
 * @property \Cake\ORM\Association\HasMany $FeedsToday
 * @property \Cake\ORM\Association\HasMany $FeedsTwoDays
 * @property \Cake\ORM\Association\HasMany $FeedsYesterday
 * @property \Cake\ORM\Association\HasMany $LikesFeeds
 * @property \Cake\ORM\Association\BelongsToMany $Publicities
 *
 * @method \App\Model\Entity\Feed get($primaryKey, $options = [])
 * @method \App\Model\Entity\Feed newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Feed[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Feed|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Feed patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Feed[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Feed findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FeedsTable extends Table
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

        $this->setTable('feeds');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Pages', [
            'foreignKey' => 'page_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('CommentsFeeds', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('Complaints', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsControls', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsFourDays', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsThreeDays', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsToday', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsTwoDays', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('FeedsYesterday', [
            'foreignKey' => 'feed_id'
        ]);
        $this->hasMany('LikesFeeds', [
            'foreignKey' => 'feed_id'
        ]);
        $this->belongsToMany('Publicities', [
            'foreignKey' => 'feed_id',
            'targetForeignKey' => 'publicity_id',
            'joinTable' => 'publicities_feeds'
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
            ->allowEmpty('title');

        $validator
            ->allowEmpty('file_patch');

        $validator
            ->boolean('active')
            ->allowEmpty('active');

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

        return $rules;
    }
}
