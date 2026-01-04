<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Adverts Model
 *
 * @property \Cake\ORM\Association\HasMany $PublicitiesAdverts
 *
 * @method \App\Model\Entity\Advert get($primaryKey, $options = [])
 * @method \App\Model\Entity\Advert newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Advert[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Advert|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Advert patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Advert[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Advert findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AdvertsTable extends Table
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

        $this->setTable('adverts');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('PublicitiesAdverts', [
            'foreignKey' => 'advert_id'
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
            ->allowEmpty('image_patch');

        return $validator;
    }
}
