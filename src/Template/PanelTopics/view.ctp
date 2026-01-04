<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Panel Topic'), ['action' => 'edit', $panelTopic->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Panel Topic'), ['action' => 'delete', $panelTopic->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panelTopic->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Panel Topics'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel Topic'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="panelTopics view large-9 medium-8 columns content">
    <h3><?= h($panelTopic->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($panelTopic->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($panelTopic->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($panelTopic->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($panelTopic->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $panelTopic->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
