<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Share Entity
 *
 * @property int $id
 * @property int $page_id
 * @property int $eventType_id
 * @property int $subCategory_id
 * @property string $description
 * @property string $address
 * @property string $event_name
 * @property string $activity_area
 * @property float $spend_from
 * @property float $spend_to
 * @property bool $donate
 * @property bool $lend
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property bool $active
 * @property string $dt_s
 *
 * @property \App\Model\Entity\Page $page
 * @property \App\Model\Entity\EventType $event_type
 * @property \App\Model\Entity\SubCategory $sub_category
 * @property \App\Model\Entity\Flower[] $flowers
 * @property \App\Model\Entity\LikesShare[] $likes_shares
 * @property \App\Model\Entity\SharesPhoto[] $shares_photos
 * @property \App\Model\Entity\Publicity[] $publicities
 * @property \App\Model\Entity\City[] $cities
 */
class Share extends Entity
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
