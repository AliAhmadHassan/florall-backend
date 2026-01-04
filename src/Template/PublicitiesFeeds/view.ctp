<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Publicities Feed'), ['action' => 'edit', $publicitiesFeed->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Publicities Feed'), ['action' => 'delete', $publicitiesFeed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesFeed->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Feeds'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Feed'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="publicitiesFeeds view large-9 medium-8 columns content">
    <h3><?= h($publicitiesFeed->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Publicity') ?></th>
            <td><?= $publicitiesFeed->has('publicity') ? $this->Html->link($publicitiesFeed->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesFeed->publicity->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $publicitiesFeed->has('feed') ? $this->Html->link($publicitiesFeed->feed->title, ['controller' => 'Feeds', 'action' => 'view', $publicitiesFeed->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($publicitiesFeed->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($publicitiesFeed->created) ?></td>
        </tr>
    </table>
</div>
