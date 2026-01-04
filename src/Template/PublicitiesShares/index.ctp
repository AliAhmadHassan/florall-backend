<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Publicities Share'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicitiesShares index large-9 medium-8 columns content">
    <h3><?= __('Publicities Shares') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('share_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicitiesShares as $publicitiesShare): ?>
            <tr>
                <td><?= $this->Number->format($publicitiesShare->id) ?></td>
                <td><?= $publicitiesShare->has('publicity') ? $this->Html->link($publicitiesShare->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesShare->publicity->id]) : '' ?></td>
                <td><?= $publicitiesShare->has('share') ? $this->Html->link($publicitiesShare->share->id, ['controller' => 'Shares', 'action' => 'view', $publicitiesShare->share->id]) : '' ?></td>
                <td><?= h($publicitiesShare->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $publicitiesShare->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $publicitiesShare->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $publicitiesShare->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesShare->id)]) ?>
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
