<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Likes Panel Photo'), ['action' => 'edit', $likesPanelPhoto->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Likes Panel Photo'), ['action' => 'delete', $likesPanelPhoto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanelPhoto->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Likes Panel Photos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Panel Photo'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['controller' => 'PanelPhotos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['controller' => 'PanelPhotos', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="likesPanelPhotos view large-9 medium-8 columns content">
    <h3><?= h($likesPanelPhoto->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Panel Photo') ?></th>
            <td><?= $likesPanelPhoto->has('panel_photo') ? $this->Html->link($likesPanelPhoto->panel_photo->id, ['controller' => 'PanelPhotos', 'action' => 'view', $likesPanelPhoto->panel_photo->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $likesPanelPhoto->has('page') ? $this->Html->link($likesPanelPhoto->page->name, ['controller' => 'Pages', 'action' => 'view', $likesPanelPhoto->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($likesPanelPhoto->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($likesPanelPhoto->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($likesPanelPhoto->modified) ?></td>
        </tr>
    </table>
</div>
