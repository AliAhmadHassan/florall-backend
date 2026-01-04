<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Shares Photo'), ['action' => 'edit', $sharesPhoto->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Shares Photo'), ['action' => 'delete', $sharesPhoto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sharesPhoto->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Shares Photos'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Shares Photo'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="sharesPhotos view large-9 medium-8 columns content">
    <h3><?= h($sharesPhoto->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $sharesPhoto->has('share') ? $this->Html->link($sharesPhoto->share->id, ['controller' => 'Shares', 'action' => 'view', $sharesPhoto->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('PhotoPatch') ?></th>
            <td><?= h($sharesPhoto->photoPatch) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($sharesPhoto->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($sharesPhoto->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($sharesPhoto->modified) ?></td>
        </tr>
    </table>
</div>
