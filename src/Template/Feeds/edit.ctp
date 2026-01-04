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
                ['action' => 'delete', $feed->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $feed->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Comments Feeds'), ['controller' => 'CommentsFeeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Comments Feed'), ['controller' => 'CommentsFeeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Complaints'), ['controller' => 'Complaints', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Complaint'), ['controller' => 'Complaints', 'action' => 'add']) ?></li>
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
        <li><?= $this->Html->link(__('List Likes Feeds'), ['controller' => 'LikesFeeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['controller' => 'LikesFeeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities Feeds'), ['controller' => 'PublicitiesFeeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicities Feed'), ['controller' => 'PublicitiesFeeds', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="feeds form large-9 medium-8 columns content">
    <?= $this->Form->create($feed) ?>
    <fieldset>
        <legend><?= __('Edit Feed') ?></legend>
        <?php
            echo $this->Form->control('page_id', ['options' => $pages]);
            echo $this->Form->control('title');
            echo $this->Form->control('file_patch');
            echo $this->Form->control('active');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
