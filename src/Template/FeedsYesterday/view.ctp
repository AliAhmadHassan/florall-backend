<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Yesterday'), ['action' => 'edit', $feedsYesterday->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Yesterday'), ['action' => 'delete', $feedsYesterday->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsYesterday->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Yesterday'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Yesterday'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsYesterday view large-9 medium-8 columns content">
    <h3><?= h($feedsYesterday->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsYesterday->has('feed') ? $this->Html->link($feedsYesterday->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsYesterday->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feedsYesterday->has('page') ? $this->Html->link($feedsYesterday->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsYesterday->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsYesterday->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feedsYesterday->created) ?></td>
        </tr>
    </table>
</div>
