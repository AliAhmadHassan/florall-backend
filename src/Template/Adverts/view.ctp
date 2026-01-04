<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Advert'), ['action' => 'edit', $advert->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Advert'), ['action' => 'delete', $advert->id], ['confirm' => __('Are you sure you want to delete # {0}?', $advert->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Adverts'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Advert'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Adverts'), ['controller' => 'PublicitiesAdverts', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['controller' => 'PublicitiesAdverts', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="adverts view large-9 medium-8 columns content">
    <h3><?= h($advert->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Image Patch') ?></th>
            <td><?= h($advert->image_patch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($advert->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($advert->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($advert->modified) ?></td>
        </tr>
    </table>
</div>
