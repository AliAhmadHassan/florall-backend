<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Publicities Advert'), ['action' => 'edit', $publicitiesAdvert->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Publicities Advert'), ['action' => 'delete', $publicitiesAdvert->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesAdvert->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Adverts'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Adverts'), ['controller' => 'Adverts', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Advert'), ['controller' => 'Adverts', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="publicitiesAdverts view large-9 medium-8 columns content">
    <h3><?= h($publicitiesAdvert->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Publicity') ?></th>
            <td><?= $publicitiesAdvert->has('publicity') ? $this->Html->link($publicitiesAdvert->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesAdvert->publicity->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Advert') ?></th>
            <td><?= $publicitiesAdvert->has('advert') ? $this->Html->link($publicitiesAdvert->advert->id, ['controller' => 'Adverts', 'action' => 'view', $publicitiesAdvert->advert->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($publicitiesAdvert->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($publicitiesAdvert->created) ?></td>
        </tr>
    </table>
</div>
