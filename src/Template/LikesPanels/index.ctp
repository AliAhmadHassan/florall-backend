<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="likesPanels index large-9 medium-8 columns content">
    <h3><?= __('Likes Panels') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('panel_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($likesPanels as $likesPanel): ?>
            <tr>
                <td><?= $this->Number->format($likesPanel->id) ?></td>
                <td><?= $likesPanel->has('page') ? $this->Html->link($likesPanel->page->name, ['controller' => 'Pages', 'action' => 'view', $likesPanel->page->id]) : '' ?></td>
                <td><?= $likesPanel->has('panel') ? $this->Html->link($likesPanel->panel->title, ['controller' => 'Panels', 'action' => 'view', $likesPanel->panel->id]) : '' ?></td>
                <td><?= h($likesPanel->created) ?></td>
                <td><?= h($likesPanel->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $likesPanel->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $likesPanel->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $likesPanel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanel->id)]) ?>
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
