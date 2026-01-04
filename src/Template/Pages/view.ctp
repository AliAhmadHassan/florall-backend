<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Page'), ['action' => 'edit', $page->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Page'), ['action' => 'delete', $page->id], ['confirm' => __('Are you sure you want to delete # {0}?', $page->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Activities'), ['controller' => 'Activities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Activity'), ['controller' => 'Activities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Comments Feeds'), ['controller' => 'CommentsFeeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Comments Feed'), ['controller' => 'CommentsFeeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Comments Shares'), ['controller' => 'CommentsShares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Comments Share'), ['controller' => 'CommentsShares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Complaints'), ['controller' => 'Complaints', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Complaint'), ['controller' => 'Complaints', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Contacts'), ['controller' => 'Contacts', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Contact'), ['controller' => 'Contacts', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Four Days'), ['controller' => 'FeedsFourDays', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Four Day'), ['controller' => 'FeedsFourDays', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Three Days'), ['controller' => 'FeedsThreeDays', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Three Day'), ['controller' => 'FeedsThreeDays', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Today'), ['controller' => 'FeedsToday', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Today'), ['controller' => 'FeedsToday', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Two Days'), ['controller' => 'FeedsTwoDays', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Two Day'), ['controller' => 'FeedsTwoDays', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Yesterday'), ['controller' => 'FeedsYesterday', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Yesterday'), ['controller' => 'FeedsYesterday', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Follows'), ['controller' => 'Follows', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Follow'), ['controller' => 'Follows', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Invites'), ['controller' => 'Invites', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Invite'), ['controller' => 'Invites', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Feeds'), ['controller' => 'LikesFeeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['controller' => 'LikesFeeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Panel Photos'), ['controller' => 'LikesPanelPhotos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Panel Photo'), ['controller' => 'LikesPanelPhotos', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['controller' => 'LikesPanels', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['controller' => 'LikesPanels', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Shares'), ['controller' => 'LikesShares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Share'), ['controller' => 'LikesShares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="pages view large-9 medium-8 columns content">
    <h3><?= h($page->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $page->has('user') ? $this->Html->link($page->user->name, ['controller' => 'Users', 'action' => 'view', $page->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($page->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Photo Patch') ?></th>
            <td><?= h($page->photo_patch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($page->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($page->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($page->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Privacity') ?></th>
            <td><?= $page->privacity ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Businesses') ?></th>
            <td><?= $page->businesses ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Activities') ?></h4>
        <?php if (!empty($page->activities)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Userof Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('ActivitiesType Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->activities as $activities): ?>
            <tr>
                <td><?= h($activities->id) ?></td>
                <td><?= h($activities->userof_id) ?></td>
                <td><?= h($activities->page_id) ?></td>
                <td><?= h($activities->activitiesType_id) ?></td>
                <td><?= h($activities->created) ?></td>
                <td><?= h($activities->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Activities', 'action' => 'view', $activities->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Activities', 'action' => 'edit', $activities->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Activities', 'action' => 'delete', $activities->id], ['confirm' => __('Are you sure you want to delete # {0}?', $activities->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Comments Feeds') ?></h4>
        <?php if (!empty($page->comments_feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->comments_feeds as $commentsFeeds): ?>
            <tr>
                <td><?= h($commentsFeeds->id) ?></td>
                <td><?= h($commentsFeeds->page_id) ?></td>
                <td><?= h($commentsFeeds->feed_id) ?></td>
                <td><?= h($commentsFeeds->description) ?></td>
                <td><?= h($commentsFeeds->created) ?></td>
                <td><?= h($commentsFeeds->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'CommentsFeeds', 'action' => 'view', $commentsFeeds->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'CommentsFeeds', 'action' => 'edit', $commentsFeeds->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'CommentsFeeds', 'action' => 'delete', $commentsFeeds->id], ['confirm' => __('Are you sure you want to delete # {0}?', $commentsFeeds->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Comments Shares') ?></h4>
        <?php if (!empty($page->comments_shares)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Shares Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->comments_shares as $commentsShares): ?>
            <tr>
                <td><?= h($commentsShares->id) ?></td>
                <td><?= h($commentsShares->page_id) ?></td>
                <td><?= h($commentsShares->shares_id) ?></td>
                <td><?= h($commentsShares->created) ?></td>
                <td><?= h($commentsShares->modified) ?></td>
                <td><?= h($commentsShares->description) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'CommentsShares', 'action' => 'view', $commentsShares->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'CommentsShares', 'action' => 'edit', $commentsShares->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'CommentsShares', 'action' => 'delete', $commentsShares->id], ['confirm' => __('Are you sure you want to delete # {0}?', $commentsShares->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Complaints') ?></h4>
        <?php if (!empty($page->complaints)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->complaints as $complaints): ?>
            <tr>
                <td><?= h($complaints->id) ?></td>
                <td><?= h($complaints->page_id) ?></td>
                <td><?= h($complaints->feed_id) ?></td>
                <td><?= h($complaints->created) ?></td>
                <td><?= h($complaints->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Complaints', 'action' => 'view', $complaints->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Complaints', 'action' => 'edit', $complaints->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Complaints', 'action' => 'delete', $complaints->id], ['confirm' => __('Are you sure you want to delete # {0}?', $complaints->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Contacts') ?></h4>
        <?php if (!empty($page->contacts)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('City Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Phone Ddi') ?></th>
                <th scope="col"><?= __('Phone Ddd') ?></th>
                <th scope="col"><?= __('Phone Number') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->contacts as $contacts): ?>
            <tr>
                <td><?= h($contacts->id) ?></td>
                <td><?= h($contacts->city_id) ?></td>
                <td><?= h($contacts->page_id) ?></td>
                <td><?= h($contacts->phone_ddi) ?></td>
                <td><?= h($contacts->phone_ddd) ?></td>
                <td><?= h($contacts->phone_number) ?></td>
                <td><?= h($contacts->created) ?></td>
                <td><?= h($contacts->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Contacts', 'action' => 'view', $contacts->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Contacts', 'action' => 'edit', $contacts->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Contacts', 'action' => 'delete', $contacts->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contacts->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds') ?></h4>
        <?php if (!empty($page->feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('File Patch') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds as $feeds): ?>
            <tr>
                <td><?= h($feeds->id) ?></td>
                <td><?= h($feeds->page_id) ?></td>
                <td><?= h($feeds->title) ?></td>
                <td><?= h($feeds->file_patch) ?></td>
                <td><?= h($feeds->active) ?></td>
                <td><?= h($feeds->created) ?></td>
                <td><?= h($feeds->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Feeds', 'action' => 'view', $feeds->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Feeds', 'action' => 'edit', $feeds->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Feeds', 'action' => 'delete', $feeds->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feeds->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds Four Days') ?></h4>
        <?php if (!empty($page->feeds_four_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds_four_days as $feedsFourDays): ?>
            <tr>
                <td><?= h($feedsFourDays->id) ?></td>
                <td><?= h($feedsFourDays->page_id) ?></td>
                <td><?= h($feedsFourDays->feed_id) ?></td>
                <td><?= h($feedsFourDays->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FeedsFourDays', 'action' => 'view', $feedsFourDays->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FeedsFourDays', 'action' => 'edit', $feedsFourDays->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FeedsFourDays', 'action' => 'delete', $feedsFourDays->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsFourDays->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds Three Days') ?></h4>
        <?php if (!empty($page->feeds_three_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds_three_days as $feedsThreeDays): ?>
            <tr>
                <td><?= h($feedsThreeDays->id) ?></td>
                <td><?= h($feedsThreeDays->page_id) ?></td>
                <td><?= h($feedsThreeDays->feed_id) ?></td>
                <td><?= h($feedsThreeDays->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FeedsThreeDays', 'action' => 'view', $feedsThreeDays->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FeedsThreeDays', 'action' => 'edit', $feedsThreeDays->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FeedsThreeDays', 'action' => 'delete', $feedsThreeDays->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsThreeDays->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds Today') ?></h4>
        <?php if (!empty($page->feeds_today)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds_today as $feedsToday): ?>
            <tr>
                <td><?= h($feedsToday->id) ?></td>
                <td><?= h($feedsToday->feed_id) ?></td>
                <td><?= h($feedsToday->page_id) ?></td>
                <td><?= h($feedsToday->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FeedsToday', 'action' => 'view', $feedsToday->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FeedsToday', 'action' => 'edit', $feedsToday->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FeedsToday', 'action' => 'delete', $feedsToday->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsToday->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds Two Days') ?></h4>
        <?php if (!empty($page->feeds_two_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds_two_days as $feedsTwoDays): ?>
            <tr>
                <td><?= h($feedsTwoDays->id) ?></td>
                <td><?= h($feedsTwoDays->page_id) ?></td>
                <td><?= h($feedsTwoDays->feed_id) ?></td>
                <td><?= h($feedsTwoDays->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FeedsTwoDays', 'action' => 'view', $feedsTwoDays->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FeedsTwoDays', 'action' => 'edit', $feedsTwoDays->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FeedsTwoDays', 'action' => 'delete', $feedsTwoDays->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsTwoDays->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds Yesterday') ?></h4>
        <?php if (!empty($page->feeds_yesterday)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->feeds_yesterday as $feedsYesterday): ?>
            <tr>
                <td><?= h($feedsYesterday->id) ?></td>
                <td><?= h($feedsYesterday->feed_id) ?></td>
                <td><?= h($feedsYesterday->page_id) ?></td>
                <td><?= h($feedsYesterday->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FeedsYesterday', 'action' => 'view', $feedsYesterday->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FeedsYesterday', 'action' => 'edit', $feedsYesterday->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FeedsYesterday', 'action' => 'delete', $feedsYesterday->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsYesterday->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Follows') ?></h4>
        <?php if (!empty($page->follows)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Follows Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Accepted') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->follows as $follows): ?>
            <tr>
                <td><?= h($follows->id) ?></td>
                <td><?= h($follows->follows_id) ?></td>
                <td><?= h($follows->page_id) ?></td>
                <td><?= h($follows->created) ?></td>
                <td><?= h($follows->modified) ?></td>
                <td><?= h($follows->Accepted) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Follows', 'action' => 'view', $follows->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Follows', 'action' => 'edit', $follows->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Follows', 'action' => 'delete', $follows->id], ['confirm' => __('Are you sure you want to delete # {0}?', $follows->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Invites') ?></h4>
        <?php if (!empty($page->invites)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Email') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Sended') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->invites as $invites): ?>
            <tr>
                <td><?= h($invites->id) ?></td>
                <td><?= h($invites->page_id) ?></td>
                <td><?= h($invites->email) ?></td>
                <td><?= h($invites->created) ?></td>
                <td><?= h($invites->modified) ?></td>
                <td><?= h($invites->sended) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Invites', 'action' => 'view', $invites->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Invites', 'action' => 'edit', $invites->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Invites', 'action' => 'delete', $invites->id], ['confirm' => __('Are you sure you want to delete # {0}?', $invites->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Likes Feeds') ?></h4>
        <?php if (!empty($page->likes_feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->likes_feeds as $likesFeeds): ?>
            <tr>
                <td><?= h($likesFeeds->id) ?></td>
                <td><?= h($likesFeeds->page_id) ?></td>
                <td><?= h($likesFeeds->feed_id) ?></td>
                <td><?= h($likesFeeds->created) ?></td>
                <td><?= h($likesFeeds->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesFeeds', 'action' => 'view', $likesFeeds->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesFeeds', 'action' => 'edit', $likesFeeds->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesFeeds', 'action' => 'delete', $likesFeeds->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesFeeds->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Likes Panel Photos') ?></h4>
        <?php if (!empty($page->likes_panel_photos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('PanelPhoto Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->likes_panel_photos as $likesPanelPhotos): ?>
            <tr>
                <td><?= h($likesPanelPhotos->id) ?></td>
                <td><?= h($likesPanelPhotos->panelPhoto_id) ?></td>
                <td><?= h($likesPanelPhotos->page_id) ?></td>
                <td><?= h($likesPanelPhotos->created) ?></td>
                <td><?= h($likesPanelPhotos->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesPanelPhotos', 'action' => 'view', $likesPanelPhotos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesPanelPhotos', 'action' => 'edit', $likesPanelPhotos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesPanelPhotos', 'action' => 'delete', $likesPanelPhotos->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanelPhotos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Likes Panels') ?></h4>
        <?php if (!empty($page->likes_panels)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Panel Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->likes_panels as $likesPanels): ?>
            <tr>
                <td><?= h($likesPanels->id) ?></td>
                <td><?= h($likesPanels->page_id) ?></td>
                <td><?= h($likesPanels->panel_id) ?></td>
                <td><?= h($likesPanels->created) ?></td>
                <td><?= h($likesPanels->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesPanels', 'action' => 'view', $likesPanels->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesPanels', 'action' => 'edit', $likesPanels->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesPanels', 'action' => 'delete', $likesPanels->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanels->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Likes Shares') ?></h4>
        <?php if (!empty($page->likes_shares)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Share Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->likes_shares as $likesShares): ?>
            <tr>
                <td><?= h($likesShares->id) ?></td>
                <td><?= h($likesShares->page_id) ?></td>
                <td><?= h($likesShares->share_id) ?></td>
                <td><?= h($likesShares->created) ?></td>
                <td><?= h($likesShares->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesShares', 'action' => 'view', $likesShares->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesShares', 'action' => 'edit', $likesShares->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesShares', 'action' => 'delete', $likesShares->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesShares->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Panels') ?></h4>
        <?php if (!empty($page->panels)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('PanelTopic Id') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Privated') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->panels as $panels): ?>
            <tr>
                <td><?= h($panels->id) ?></td>
                <td><?= h($panels->page_id) ?></td>
                <td><?= h($panels->PanelTopic_id) ?></td>
                <td><?= h($panels->title) ?></td>
                <td><?= h($panels->description) ?></td>
                <td><?= h($panels->privated) ?></td>
                <td><?= h($panels->active) ?></td>
                <td><?= h($panels->created) ?></td>
                <td><?= h($panels->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Panels', 'action' => 'view', $panels->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Panels', 'action' => 'edit', $panels->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Panels', 'action' => 'delete', $panels->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panels->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Shares') ?></h4>
        <?php if (!empty($page->shares)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('EventType Id') ?></th>
                <th scope="col"><?= __('SubCategory Id') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Date') ?></th>
                <th scope="col"><?= __('Address') ?></th>
                <th scope="col"><?= __('Event Name') ?></th>
                <th scope="col"><?= __('Activity Area') ?></th>
                <th scope="col"><?= __('Spend From') ?></th>
                <th scope="col"><?= __('Spend To') ?></th>
                <th scope="col"><?= __('Donate') ?></th>
                <th scope="col"><?= __('Lend') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->shares as $shares): ?>
            <tr>
                <td><?= h($shares->id) ?></td>
                <td><?= h($shares->page_id) ?></td>
                <td><?= h($shares->eventType_id) ?></td>
                <td><?= h($shares->subCategory_id) ?></td>
                <td><?= h($shares->description) ?></td>
                <td><?= h($shares->date) ?></td>
                <td><?= h($shares->address) ?></td>
                <td><?= h($shares->event_name) ?></td>
                <td><?= h($shares->activity_area) ?></td>
                <td><?= h($shares->spend_from) ?></td>
                <td><?= h($shares->spend_to) ?></td>
                <td><?= h($shares->donate) ?></td>
                <td><?= h($shares->lend) ?></td>
                <td><?= h($shares->active) ?></td>
                <td><?= h($shares->created) ?></td>
                <td><?= h($shares->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Shares', 'action' => 'view', $shares->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Shares', 'action' => 'edit', $shares->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Shares', 'action' => 'delete', $shares->id], ['confirm' => __('Are you sure you want to delete # {0}?', $shares->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Stories') ?></h4>
        <?php if (!empty($page->stories)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($page->stories as $stories): ?>
            <tr>
                <td><?= h($stories->id) ?></td>
                <td><?= h($stories->page_id) ?></td>
                <td><?= h($stories->title) ?></td>
                <td><?= h($stories->created) ?></td>
                <td><?= h($stories->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Stories', 'action' => 'view', $stories->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Stories', 'action' => 'edit', $stories->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Stories', 'action' => 'delete', $stories->id], ['confirm' => __('Are you sure you want to delete # {0}?', $stories->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
