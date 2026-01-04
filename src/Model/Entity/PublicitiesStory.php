<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PublicitiesStory Entity
 *
 * @property int $id
 * @property int $publicity_id
 * @property int $storie_id
 * @property \Cake\I18n\Time $created
 *
 * @property \App\Model\Entity\Publicity $publicity
 * @property \App\Model\Entity\Story $story
 */
class PublicitiesStory extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false,
        'publicity_id' => false,
        'storie_id' => false
    ];
}
