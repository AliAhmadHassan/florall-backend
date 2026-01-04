<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Panels Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Pages
 * @property \Cake\ORM\Association\BelongsTo $PanelTopics
 * @property \Cake\ORM\Association\HasMany $LikesPanels
 * @property \Cake\ORM\Association\HasMany $PanelPhotos
 *
 * @method \App\Model\Entity\Panel get($primaryKey, $options = [])
 * @method \App\Model\Entity\Panel newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Panel[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Panel|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Panel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Panel[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Panel findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PanelsTable extends Table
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

        $this->setTable('panels');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Pages', [
            'foreignKey' => 'page_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('PanelTopics', [
            'foreignKey' => 'PanelTopic_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('LikesPanels', [
            'foreignKey' => 'panel_id'
        ]);
        $this->hasMany('PanelPhotos', [
            'foreignKey' => 'panel_id'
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
            ->allowEmpty('description');

        $validator
            ->boolean('privated')
            ->allowEmpty('privated');

        $validator
            ->boolean('active')
            ->allowEmpty('active');

        $validator
            ->allowEmpty('path_cover');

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
        $rules->add($rules->existsIn(['PanelTopic_id'], 'PanelTopics'));

        return $rules;
    }
}
