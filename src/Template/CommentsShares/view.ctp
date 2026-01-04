<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Comments Share'), ['action' => 'edit', $commentsShare->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Comments Share'), ['action' => 'delete', $commentsShare->id], ['confirm' => __('Are you sure you want to delete # {0}?', $commentsShare->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Comments Shares'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Comments Share'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="commentsShares view large-9 medium-8 columns content">
    <h3><?= h($commentsShare->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $commentsShare->has('page') ? $this->Html->link($commentsShare->page->name, ['controller' => 'Pages', 'action' => 'view', $commentsShare->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $commentsShare->has('share') ? $this->Html->link($commentsShare->share->id, ['controller' => 'Shares', 'action' => 'view', $commentsShare->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Description') ?></th>
            <td><?= h($commentsShare->description) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($commentsShare->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($commentsShare->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($commentsShare->modified) ?></td>
        </tr>
    </table>
</div>
