<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Silence'), ['action' => 'edit', $silence->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Silence'), ['action' => 'delete', $silence->id], ['confirm' => __('Are you sure you want to delete # {0}?', $silence->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Silences'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Silence'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="silences view large-9 medium-8 columns content">
    <h3><?= h($silence->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $silence->has('user') ? $this->Html->link($silence->user->name, ['controller' => 'Users', 'action' => 'view', $silence->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $silence->has('feed') ? $this->Html->link($silence->feed->title, ['controller' => 'Feeds', 'action' => 'view', $silence->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($silence->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($silence->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($silence->modified) ?></td>
        </tr>
    </table>
</div>
