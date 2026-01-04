<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Publicities Share'), ['action' => 'edit', $publicitiesShare->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Publicities Share'), ['action' => 'delete', $publicitiesShare->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesShare->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Shares'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Share'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="publicitiesShares view large-9 medium-8 columns content">
    <h3><?= h($publicitiesShare->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Publicity') ?></th>
            <td><?= $publicitiesShare->has('publicity') ? $this->Html->link($publicitiesShare->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesShare->publicity->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $publicitiesShare->has('share') ? $this->Html->link($publicitiesShare->share->id, ['controller' => 'Shares', 'action' => 'view', $publicitiesShare->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($publicitiesShare->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($publicitiesShare->created) ?></td>
        </tr>
    </table>
</div>
