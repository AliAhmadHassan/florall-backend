<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Publicity Entity
 *
 * @property int $id
 * @property int $business_id
 * @property \Cake\I18n\Time $publicity_start
 * @property \Cake\I18n\Time $publicity_end
 * @property float $quota
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\Page $page
 * @property \App\Model\Entity\PublicitiesAdvert[] $publicities_adverts
 * @property \App\Model\Entity\Feed[] $feeds
 * @property \App\Model\Entity\Share[] $shares
 * @property \App\Model\Entity\Story[] $stories
 */
class Publicity extends Entity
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
        'id' => false
    ];
}
