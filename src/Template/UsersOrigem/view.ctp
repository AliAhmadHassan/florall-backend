<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Users Origem'), ['action' => 'edit', $usersOrigem->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Users Origem'), ['action' => 'delete', $usersOrigem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usersOrigem->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Users Origem'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Users Origem'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="usersOrigem view large-9 medium-8 columns content">
    <h3><?= h($usersOrigem->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($usersOrigem->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($usersOrigem->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($usersOrigem->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($usersOrigem->created) ?></td>
        </tr>
    </table>
</div>
