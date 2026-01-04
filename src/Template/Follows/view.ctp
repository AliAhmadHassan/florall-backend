<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Follow'), ['action' => 'edit', $follow->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Follow'), ['action' => 'delete', $follow->id], ['confirm' => __('Are you sure you want to delete # {0}?', $follow->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Follows'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Follow'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Follows'), ['controller' => 'Follows', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Follow'), ['controller' => 'Follows', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="follows view large-9 medium-8 columns content">
    <h3><?= h($follow->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Follow') ?></th>
            <td><?= $follow->has('follow') ? $this->Html->link($follow->follow->id, ['controller' => 'Follows', 'action' => 'view', $follow->follow->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $follow->has('page') ? $this->Html->link($follow->page->name, ['controller' => 'Pages', 'action' => 'view', $follow->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($follow->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($follow->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($follow->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Accepted') ?></th>
            <td><?= $follow->accepted ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
