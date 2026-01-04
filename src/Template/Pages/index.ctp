<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Page'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Activities'), ['controller' => 'Activities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Activity'), ['controller' => 'Activities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Comments Feeds'), ['controller' => 'CommentsFeeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Comments Feed'), ['controller' => 'CommentsFeeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Comments Shares'), ['controller' => 'CommentsShares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Comments Share'), ['controller' => 'CommentsShares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Complaints'), ['controller' => 'Complaints', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Complaint'), ['controller' => 'Complaints', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Contacts'), ['controller' => 'Contacts', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Contact'), ['controller' => 'Contacts', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds Four Days'), ['controller' => 'FeedsFourDays', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feeds Four Day'), ['controller' => 'FeedsFourDays', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds Three Days'), ['controller' => 'FeedsThreeDays', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feeds Three Day'), ['controller' => 'FeedsThreeDays', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds Today'), ['controller' => 'FeedsToday', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feeds Today'), ['controller' => 'FeedsToday', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds Two Days'), ['controller' => 'FeedsTwoDays', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feeds Two Day'), ['controller' => 'FeedsTwoDays', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds Yesterday'), ['controller' => 'FeedsYesterday', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feeds Yesterday'), ['controller' => 'FeedsYesterday', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Follows'), ['controller' => 'Follows', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Follow'), ['controller' => 'Follows', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Invites'), ['controller' => 'Invites', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Invite'), ['controller' => 'Invites', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Feeds'), ['controller' => 'LikesFeeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['controller' => 'LikesFeeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Panel Photos'), ['controller' => 'LikesPanelPhotos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Panel Photo'), ['controller' => 'LikesPanelPhotos', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['controller' => 'LikesPanels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['controller' => 'LikesPanels', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Shares'), ['controller' => 'LikesShares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Share'), ['controller' => 'LikesShares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="pages index large-9 medium-8 columns content">
    <h3><?= __('Pages') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('photo_patch') ?></th>
                <th scope="col"><?= $this->Paginator->sort('privacity') ?></th>
                <th scope="col"><?= $this->Paginator->sort('businesses') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pages as $page): ?>
            <tr>
                <td><?= $this->Number->format($page->id) ?></td>
                <td><?= $page->has('user') ? $this->Html->link($page->user->name, ['controller' => 'Users', 'action' => 'view', $page->user->id]) : '' ?></td>
                <td><?= h($page->name) ?></td>
                <td><?= h($page->photo_patch) ?></td>
                <td><?= h($page->privacity) ?></td>
                <td><?= h($page->businesses) ?></td>
                <td><?= h($page->created) ?></td>
                <td><?= h($page->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $page->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $page->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $page->id], ['confirm' => __('Are you sure you want to delete # {0}?', $page->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>
