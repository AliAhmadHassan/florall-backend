<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Likes Feed'), ['action' => 'edit', $likesFeed->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Likes Feed'), ['action' => 'delete', $likesFeed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesFeed->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Likes Feeds'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="likesFeeds view large-9 medium-8 columns content">
    <h3><?= h($likesFeed->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $likesFeed->has('page') ? $this->Html->link($likesFeed->page->name, ['controller' => 'Pages', 'action' => 'view', $likesFeed->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $likesFeed->has('feed') ? $this->Html->link($likesFeed->feed->title, ['controller' => 'Feeds', 'action' => 'view', $likesFeed->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($likesFeed->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($likesFeed->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($likesFeed->modified) ?></td>
        </tr>
    </table>
</div>
