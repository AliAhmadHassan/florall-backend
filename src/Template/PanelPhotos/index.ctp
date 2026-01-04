<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="panelPhotos index large-9 medium-8 columns content">
    <h3><?= __('Panel Photos') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('panel_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('photo_patch') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($panelPhotos as $panelPhoto): ?>
            <tr>
                <td><?= $this->Number->format($panelPhoto->id) ?></td>
                <td><?= $panelPhoto->has('panel') ? $this->Html->link($panelPhoto->panel->title, ['controller' => 'Panels', 'action' => 'view', $panelPhoto->panel->id]) : '' ?></td>
                <td><?= h($panelPhoto->created) ?></td>
                <td><?= h($panelPhoto->modified) ?></td>
                <td><?= h($panelPhoto->photo_patch) ?></td>
                <td><?= h($panelPhoto->active) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $panelPhoto->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $panelPhoto->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $panelPhoto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panelPhoto->id)]) ?>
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
