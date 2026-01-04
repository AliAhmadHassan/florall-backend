<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Comments Feed'), ['action' => 'edit', $commentsFeed->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Comments Feed'), ['action' => 'delete', $commentsFeed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $commentsFeed->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Comments Feeds'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Comments Feed'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="commentsFeeds view large-9 medium-8 columns content">
    <h3><?= h($commentsFeed->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $commentsFeed->has('page') ? $this->Html->link($commentsFeed->page->name, ['controller' => 'Pages', 'action' => 'view', $commentsFeed->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $commentsFeed->has('feed') ? $this->Html->link($commentsFeed->feed->title, ['controller' => 'Feeds', 'action' => 'view', $commentsFeed->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Description') ?></th>
            <td><?= h($commentsFeed->description) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($commentsFeed->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($commentsFeed->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($commentsFeed->modified) ?></td>
        </tr>
    </table>
</div>
