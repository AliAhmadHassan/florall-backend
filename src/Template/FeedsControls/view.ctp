<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Control'), ['action' => 'edit', $feedsControl->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Control'), ['action' => 'delete', $feedsControl->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsControl->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Controls'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Control'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsControls view large-9 medium-8 columns content">
    <h3><?= h($feedsControl->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsControl->has('feed') ? $this->Html->link($feedsControl->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsControl->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsControl->id) ?></td>
        </tr>
    </table>
</div>
