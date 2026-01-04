<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Flower'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Colors'), ['controller' => 'Colors', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Color'), ['controller' => 'Colors', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="flowers index large-9 medium-8 columns content">
    <h3><?= __('Flowers') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('share_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('share_upgrade') ?></th>
                <th scope="col"><?= $this->Paginator->sort('colors_flexible') ?></th>
                <th scope="col"><?= $this->Paginator->sort('hired_decorator') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flowers as $flower): ?>
            <tr>
                <td><?= $this->Number->format($flower->id) ?></td>
                <td><?= $flower->has('share') ? $this->Html->link($flower->share->id, ['controller' => 'Shares', 'action' => 'view', $flower->share->id]) : '' ?></td>
                <td><?= h($flower->share_upgrade) ?></td>
                <td><?= h($flower->colors_flexible) ?></td>
                <td><?= h($flower->hired_decorator) ?></td>
                <td><?= h($flower->created) ?></td>
                <td><?= h($flower->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $flower->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $flower->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $flower->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flower->id)]) ?>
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
