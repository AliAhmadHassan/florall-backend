<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Shares City'), ['action' => 'edit', $sharesCity->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Shares City'), ['action' => 'delete', $sharesCity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sharesCity->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Shares Cities'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Shares City'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New City'), ['controller' => 'Cities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="sharesCities view large-9 medium-8 columns content">
    <h3><?= h($sharesCity->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('City') ?></th>
            <td><?= $sharesCity->has('city') ? $this->Html->link($sharesCity->city->name, ['controller' => 'Cities', 'action' => 'view', $sharesCity->city->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $sharesCity->has('share') ? $this->Html->link($sharesCity->share->id, ['controller' => 'Shares', 'action' => 'view', $sharesCity->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($sharesCity->id) ?></td>
        </tr>
    </table>
</div>
