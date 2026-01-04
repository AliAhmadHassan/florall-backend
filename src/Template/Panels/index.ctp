<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panel Topics'), ['controller' => 'PanelTopics', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel Topic'), ['controller' => 'PanelTopics', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['controller' => 'LikesPanels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['controller' => 'LikesPanels', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['controller' => 'PanelPhotos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['controller' => 'PanelPhotos', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="panels index large-9 medium-8 columns content">
    <h3><?= __('Panels') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('PanelTopic_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title') ?></th>
                <th scope="col"><?= $this->Paginator->sort('description') ?></th>
                <th scope="col"><?= $this->Paginator->sort('privated') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($panels as $panel): ?>
            <tr>
                <td><?= $this->Number->format($panel->id) ?></td>
                <td><?= $panel->has('page') ? $this->Html->link($panel->page->name, ['controller' => 'Pages', 'action' => 'view', $panel->page->id]) : '' ?></td>
                <td><?= $panel->has('panel_topic') ? $this->Html->link($panel->panel_topic->title, ['controller' => 'PanelTopics', 'action' => 'view', $panel->panel_topic->id]) : '' ?></td>
                <td><?= h($panel->title) ?></td>
                <td><?= h($panel->description) ?></td>
                <td><?= h($panel->privated) ?></td>
                <td><?= h($panel->active) ?></td>
                <td><?= h($panel->created) ?></td>
                <td><?= h($panel->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $panel->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $panel->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $panel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panel->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>
