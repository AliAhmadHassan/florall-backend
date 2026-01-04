<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Four Day'), ['action' => 'edit', $feedsFourDay->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Four Day'), ['action' => 'delete', $feedsFourDay->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsFourDay->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Four Days'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Four Day'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsFourDays view large-9 medium-8 columns content">
    <h3><?= h($feedsFourDay->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feedsFourDay->has('page') ? $this->Html->link($feedsFourDay->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsFourDay->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsFourDay->has('feed') ? $this->Html->link($feedsFourDay->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsFourDay->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsFourDay->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feedsFourDay->created) ?></td>
        </tr>
    </table>
</div>
