<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Pages Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Users
 * @property \Cake\ORM\Association\HasMany $Activities
 * @property \Cake\ORM\Association\HasMany $CommentsFeeds
 * @property \Cake\ORM\Association\HasMany $CommentsShares
 * @property \Cake\ORM\Association\HasMany $Complaints
 * @property \Cake\ORM\Association\HasMany $Contacts
 * @property \Cake\ORM\Association\HasMany $Feeds
 * @property \Cake\ORM\Association\HasMany $FeedsFourDays
 * @property \Cake\ORM\Association\HasMany $FeedsThreeDays
 * @property \Cake\ORM\Association\HasMany $FeedsToday
 * @property \Cake\ORM\Association\HasMany $FeedsTwoDays
 * @property \Cake\ORM\Association\HasMany $FeedsYesterday
 * @property \Cake\ORM\Association\HasMany $Follows
 * @property \Cake\ORM\Association\HasMany $Invites
 * @property \Cake\ORM\Association\HasMany $LikesFeeds
 * @property \Cake\ORM\Association\HasMany $LikesPanelPhotos
 * @property \Cake\ORM\Association\HasMany $LikesPanels
 * @property \Cake\ORM\Association\HasMany $LikesShares
 * @property \Cake\ORM\Association\HasMany $Panels
 * @property \Cake\ORM\Association\HasMany $Shares
 * @property \Cake\ORM\Association\HasMany $Stories
 *
 * @method \App\Model\Entity\Page get($primaryKey, $options = [])
 * @method \App\Model\Entity\Page newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Page[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Page|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Page patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Page[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Page findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PagesTable extends Table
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

        $this->setTable('pages');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('Activities', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('CommentsFeeds', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('CommentsShares', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Complaints', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Contacts', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Feeds', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('FeedsFourDays', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('FeedsThreeDays', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('FeedsToday', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('FeedsTwoDays', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('FeedsYesterday', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Follows', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Invites', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('LikesFeeds', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('LikesPanelPhotos', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('LikesPanels', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('LikesShares', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Panels', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Shares', [
            'foreignKey' => 'page_id'
        ]);
        $this->hasMany('Stories', [
            'foreignKey' => 'page_id'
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
            ->allowEmpty('name');

        $validator
            ->allowEmpty('photo_patch');

        $validator
            ->boolean('privacity')
            ->allowEmpty('privacity');

        $validator
            ->boolean('businesses')
            ->allowEmpty('businesses');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
