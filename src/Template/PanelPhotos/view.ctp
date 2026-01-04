<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Panel Photo'), ['action' => 'edit', $panelPhoto->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Panel Photo'), ['action' => 'delete', $panelPhoto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panelPhoto->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="panelPhotos view large-9 medium-8 columns content">
    <h3><?= h($panelPhoto->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Panel') ?></th>
            <td><?= $panelPhoto->has('panel') ? $this->Html->link($panelPhoto->panel->title, ['controller' => 'Panels', 'action' => 'view', $panelPhoto->panel->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Photo Patch') ?></th>
            <td><?= h($panelPhoto->photo_patch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($panelPhoto->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($panelPhoto->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($panelPhoto->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $panelPhoto->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
