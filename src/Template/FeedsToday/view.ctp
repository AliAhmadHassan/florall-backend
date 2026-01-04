<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Today'), ['action' => 'edit', $feedsToday->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Today'), ['action' => 'delete', $feedsToday->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsToday->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Today'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Today'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsToday view large-9 medium-8 columns content">
    <h3><?= h($feedsToday->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsToday->has('feed') ? $this->Html->link($feedsToday->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsToday->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feedsToday->has('page') ? $this->Html->link($feedsToday->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsToday->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsToday->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feedsToday->created) ?></td>
        </tr>
    </table>
</div>
