<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit History Movie'), ['action' => 'edit', $historyMovie->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete History Movie'), ['action' => 'delete', $historyMovie->id], ['confirm' => __('Are you sure you want to delete # {0}?', $historyMovie->id)]) ?> </li>
        <li><?= $this->Html->link(__('List History Movies'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New History Movie'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="historyMovies view large-9 medium-8 columns content">
    <h3><?= h($historyMovie->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Story') ?></th>
            <td><?= $historyMovie->has('story') ? $this->Html->link($historyMovie->story->title, ['controller' => 'Stories', 'action' => 'view', $historyMovie->story->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($historyMovie->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Movie Patch') ?></th>
            <td><?= h($historyMovie->movie_patch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($historyMovie->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($historyMovie->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($historyMovie->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $historyMovie->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
