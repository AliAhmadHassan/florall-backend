<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Color'), ['action' => 'edit', $color->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Color'), ['action' => 'delete', $color->id], ['confirm' => __('Are you sure you want to delete # {0}?', $color->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Colors'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Color'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Flowers'), ['controller' => 'Flowers', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Flower'), ['controller' => 'Flowers', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="colors view large-9 medium-8 columns content">
    <h3><?= h($color->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Flower') ?></th>
            <td><?= $color->has('flower') ? $this->Html->link($color->flower->id, ['controller' => 'Flowers', 'action' => 'view', $color->flower->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Red') ?></th>
            <td><?= h($color->red) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Green') ?></th>
            <td><?= h($color->green) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Blue') ?></th>
            <td><?= h($color->blue) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($color->id) ?></td>
        </tr>
    </table>
</div>
