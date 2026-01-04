<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Likes Panel'), ['action' => 'edit', $likesPanel->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Likes Panel'), ['action' => 'delete', $likesPanel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanel->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="likesPanels view large-9 medium-8 columns content">
    <h3><?= h($likesPanel->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $likesPanel->has('page') ? $this->Html->link($likesPanel->page->name, ['controller' => 'Pages', 'action' => 'view', $likesPanel->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Panel') ?></th>
            <td><?= $likesPanel->has('panel') ? $this->Html->link($likesPanel->panel->title, ['controller' => 'Panels', 'action' => 'view', $likesPanel->panel->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($likesPanel->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($likesPanel->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($likesPanel->modified) ?></td>
        </tr>
    </table>
</div>
