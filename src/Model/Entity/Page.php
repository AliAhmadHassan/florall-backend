<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Page Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $photo_patch
 * @property bool $privacity
 * @property bool $businesses
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Activity[] $activities
 * @property \App\Model\Entity\CommentsFeed[] $comments_feeds
 * @property \App\Model\Entity\CommentsShare[] $comments_shares
 * @property \App\Model\Entity\Complaint[] $complaints
 * @property \App\Model\Entity\Contact[] $contacts
 * @property \App\Model\Entity\Feed[] $feeds
 * @property \App\Model\Entity\FeedsFourDay[] $feeds_four_days
 * @property \App\Model\Entity\FeedsThreeDay[] $feeds_three_days
 * @property \App\Model\Entity\FeedsToday[] $feeds_today
 * @property \App\Model\Entity\FeedsTwoDay[] $feeds_two_days
 * @property \App\Model\Entity\FeedsYesterday[] $feeds_yesterday
 * @property \App\Model\Entity\Follow[] $follows
 * @property \App\Model\Entity\Invite[] $invites
 * @property \App\Model\Entity\LikesFeed[] $likes_feeds
 * @property \App\Model\Entity\LikesPanelPhoto[] $likes_panel_photos
 * @property \App\Model\Entity\LikesPanel[] $likes_panels
 * @property \App\Model\Entity\LikesShare[] $likes_shares
 * @property \App\Model\Entity\Panel[] $panels
 * @property \App\Model\Entity\Share[] $shares
 * @property \App\Model\Entity\Story[] $stories
 */
class Page extends Entity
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
