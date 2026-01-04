<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Users Origem'), ['action' => 'add']) ?></li>
    </ul>
</nav>
<div class="usersOrigem index large-9 medium-8 columns content">
    <h3><?= __('Users Origem') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usersOrigem as $usersOrigem): ?>
            <tr>
                <td><?= $this->Number->format($usersOrigem->id) ?></td>
                <td><?= h($usersOrigem->name) ?></td>
                <td><?= h($usersOrigem->modified) ?></td>
                <td><?= h($usersOrigem->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $usersOrigem->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $usersOrigem->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $usersOrigem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usersOrigem->id)]) ?>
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
