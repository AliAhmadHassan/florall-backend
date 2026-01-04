<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Feeds Three Day'), ['action' => 'edit', $feedsThreeDay->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Feeds Three Day'), ['action' => 'delete', $feedsThreeDay->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsThreeDay->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Feeds Three Days'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feeds Three Day'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="feedsThreeDays view large-9 medium-8 columns content">
    <h3><?= h($feedsThreeDay->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $feedsThreeDay->has('page') ? $this->Html->link($feedsThreeDay->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsThreeDay->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Feed') ?></th>
            <td><?= $feedsThreeDay->has('feed') ? $this->Html->link($feedsThreeDay->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsThreeDay->feed->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($feedsThreeDay->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($feedsThreeDay->created) ?></td>
        </tr>
    </table>
</div>
