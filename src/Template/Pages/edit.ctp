<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $page->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $page->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['action' => 'index']) ?></li>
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
<div class="pages form large-9 medium-8 columns content">
    <?= $this->Form->create($page) ?>
    <fieldset>
        <legend><?= __('Edit Page') ?></legend>
        <?php
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('name');
            echo $this->Form->control('photo_patch');
            echo $this->Form->control('privacity');
            echo $this->Form->control('businesses');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
