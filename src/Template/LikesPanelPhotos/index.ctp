<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Likes Panel Photo'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['controller' => 'PanelPhotos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['controller' => 'PanelPhotos', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="likesPanelPhotos index large-9 medium-8 columns content">
    <h3><?= __('Likes Panel Photos') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('panelPhoto_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($likesPanelPhotos as $likesPanelPhoto): ?>
            <tr>
                <td><?= $this->Number->format($likesPanelPhoto->id) ?></td>
                <td><?= $likesPanelPhoto->has('panel_photo') ? $this->Html->link($likesPanelPhoto->panel_photo->id, ['controller' => 'PanelPhotos', 'action' => 'view', $likesPanelPhoto->panel_photo->id]) : '' ?></td>
                <td><?= $likesPanelPhoto->has('page') ? $this->Html->link($likesPanelPhoto->page->name, ['controller' => 'Pages', 'action' => 'view', $likesPanelPhoto->page->id]) : '' ?></td>
                <td><?= h($likesPanelPhoto->created) ?></td>
                <td><?= h($likesPanelPhoto->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $likesPanelPhoto->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $likesPanelPhoto->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $likesPanelPhoto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanelPhoto->id)]) ?>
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
