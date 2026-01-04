<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Likes Share'), ['action' => 'edit', $likesShare->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Likes Share'), ['action' => 'delete', $likesShare->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesShare->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Likes Shares'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Share'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="likesShares view large-9 medium-8 columns content">
    <h3><?= h($likesShare->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $likesShare->has('page') ? $this->Html->link($likesShare->page->name, ['controller' => 'Pages', 'action' => 'view', $likesShare->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $likesShare->has('share') ? $this->Html->link($likesShare->share->id, ['controller' => 'Shares', 'action' => 'view', $likesShare->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($likesShare->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($likesShare->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($likesShare->modified) ?></td>
        </tr>
    </table>
</div>
