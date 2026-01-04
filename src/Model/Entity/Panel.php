<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Panel Entity
 *
 * @property int $id
 * @property int $page_id
 * @property int $PanelTopic_id
 * @property string $title
 * @property string $description
 * @property bool $privated
 * @property bool $active
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property string $path_cover
 *
 * @property \App\Model\Entity\Page $page
 * @property \App\Model\Entity\PanelTopic $panel_topic
 * @property \App\Model\Entity\LikesPanel[] $likes_panels
 * @property \App\Model\Entity\PanelPhoto[] $panel_photos
 */
class Panel extends Entity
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
