<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Feed Entity
 *
 * @property int $id
 * @property int $page_id
 * @property string $title
 * @property string $file_patch
 * @property bool $active
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\Page $page
 * @property \App\Model\Entity\CommentsFeed[] $comments_feeds
 * @property \App\Model\Entity\Complaint[] $complaints
 * @property \App\Model\Entity\FeedsControl[] $feeds_controls
 * @property \App\Model\Entity\FeedsFourDay[] $feeds_four_days
 * @property \App\Model\Entity\FeedsThreeDay[] $feeds_three_days
 * @property \App\Model\Entity\FeedsToday[] $feeds_today
 * @property \App\Model\Entity\FeedsTwoDay[] $feeds_two_days
 * @property \App\Model\Entity\FeedsYesterday[] $feeds_yesterday
 * @property \App\Model\Entity\LikesFeed[] $likes_feeds
 * @property \App\Model\Entity\Publicity[] $publicities
 */
class Feed extends Entity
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
