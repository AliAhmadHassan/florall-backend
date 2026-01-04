<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LikesPanelPhotos Model
 *
 * @property \Cake\ORM\Association\BelongsTo $PanelPhotos
 * @property \Cake\ORM\Association\BelongsTo $Pages
 *
 * @method \App\Model\Entity\LikesPanelPhoto get($primaryKey, $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\LikesPanelPhoto findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LikesPanelPhotosTable extends Table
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

        $this->setTable('likes_panel_photos');
        $this->setDisplayField('id');
        $this->setPrimaryKey(['id', 'panelPhoto_id', 'page_id']);

        $this->addBehavior('Timestamp');

        $this->belongsTo('PanelPhotos', [
            'foreignKey' => 'panelPhoto_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Pages', [
            'foreignKey' => 'page_id',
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
        $rules->add($rules->existsIn(['panelPhoto_id'], 'PanelPhotos'));
        $rules->add($rules->existsIn(['page_id'], 'Pages'));

        return $rules;
    }
}
