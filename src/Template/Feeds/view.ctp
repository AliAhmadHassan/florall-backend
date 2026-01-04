<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feed'), ['action' => 'edit', $feed->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feed'), ['action' => 'delete', $feed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feed->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Comments Feeds'), ['controller' => 'CommentsFeeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Comments Feed'), ['controller' => 'CommentsFeeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Complaints'), ['controller' => 'Complaints', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Complaint'), ['controller' => 'Complaints', 'action' => 'add']) ?> </li>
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
        <li><?= $this->Html->link(__('List Likes Feeds'), ['controller' => 'LikesFeeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['controller' => 'LikesFeeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Feeds'), ['controller' => 'PublicitiesFeeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Feed'), ['controller' => 'PublicitiesFeeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feeds view large-9 medium-8 columns content">
    <h3><?= h($feed->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feed->has('page') ? $this->Html->link($feed->page->name, ['controller' => 'Pages', 'action' => 'view', $feed->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($feed->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('File Patch') ?></th>
            <td><?= h($feed->file_patch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feed->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feed->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($feed->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $feed->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Comments Feeds') ?></h4>
        <?php if (!empty($feed->comments_feeds)): ?>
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
            <?php foreach ($feed->comments_feeds as $commentsFeeds): ?>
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
        <h4><?= __('Related Complaints') ?></h4>
        <?php if (!empty($feed->complaints)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->complaints as $complaints): ?>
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
        <h4><?= __('Related Feeds Four Days') ?></h4>
        <?php if (!empty($feed->feeds_four_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->feeds_four_days as $feedsFourDays): ?>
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
        <?php if (!empty($feed->feeds_three_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->feeds_three_days as $feedsThreeDays): ?>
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
        <?php if (!empty($feed->feeds_today)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->feeds_today as $feedsToday): ?>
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
        <?php if (!empty($feed->feeds_two_days)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->feeds_two_days as $feedsTwoDays): ?>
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
        <?php if (!empty($feed->feeds_yesterday)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->feeds_yesterday as $feedsYesterday): ?>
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
        <h4><?= __('Related Likes Feeds') ?></h4>
        <?php if (!empty($feed->likes_feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->likes_feeds as $likesFeeds): ?>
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
        <h4><?= __('Related Publicities Feeds') ?></h4>
        <?php if (!empty($feed->publicities_feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Publicity Id') ?></th>
                <th scope="col"><?= __('Feed Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($feed->publicities_feeds as $publicitiesFeeds): ?>
            <tr>
                <td><?= h($publicitiesFeeds->id) ?></td>
                <td><?= h($publicitiesFeeds->publicity_id) ?></td>
                <td><?= h($publicitiesFeeds->feed_id) ?></td>
                <td><?= h($publicitiesFeeds->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'PublicitiesFeeds', 'action' => 'view', $publicitiesFeeds->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'PublicitiesFeeds', 'action' => 'edit', $publicitiesFeeds->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'PublicitiesFeeds', 'action' => 'delete', $publicitiesFeeds->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesFeeds->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
