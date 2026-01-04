<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Information'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Information Types'), ['controller' => 'InformationTypes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Information Type'), ['controller' => 'InformationTypes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="informations index large-9 medium-8 columns content">
    <h3><?= __('Informations') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('informationType_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title_ptbr') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title_en') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($informations as $information): ?>
            <tr>
                <td><?= $this->Number->format($information->id) ?></td>
                <td><?= $information->has('information_type') ? $this->Html->link($information->information_type->name, ['controller' => 'InformationTypes', 'action' => 'view', $information->information_type->id]) : '' ?></td>
                <td><?= h($information->title_ptbr) ?></td>
                <td><?= h($information->title_en) ?></td>
                <td><?= h($information->created) ?></td>
                <td><?= h($information->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $information->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $information->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $information->id], ['confirm' => __('Are you sure you want to delete # {0}?', $information->id)]) ?>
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
