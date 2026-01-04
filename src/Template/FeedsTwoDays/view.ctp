<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Two Day'), ['action' => 'edit', $feedsTwoDay->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Two Day'), ['action' => 'delete', $feedsTwoDay->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsTwoDay->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Two Days'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Two Day'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsTwoDays view large-9 medium-8 columns content">
    <h3><?= h($feedsTwoDay->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feedsTwoDay->has('page') ? $this->Html->link($feedsTwoDay->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsTwoDay->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsTwoDay->has('feed') ? $this->Html->link($feedsTwoDay->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsTwoDay->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsTwoDay->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feedsTwoDay->created) ?></td>
        </tr>
    </table>
</div>
