<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Publicities Story'), ['action' => 'edit', $publicitiesStory->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Publicities Story'), ['action' => 'delete', $publicitiesStory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesStory->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Stories'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Story'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="publicitiesStories view large-9 medium-8 columns content">
    <h3><?= h($publicitiesStory->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Publicity') ?></th>
            <td><?= $publicitiesStory->has('publicity') ? $this->Html->link($publicitiesStory->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesStory->publicity->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Story') ?></th>
            <td><?= $publicitiesStory->has('story') ? $this->Html->link($publicitiesStory->story->title, ['controller' => 'Stories', 'action' => 'view', $publicitiesStory->story->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($publicitiesStory->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($publicitiesStory->created) ?></td>
        </tr>
    </table>
</div>
