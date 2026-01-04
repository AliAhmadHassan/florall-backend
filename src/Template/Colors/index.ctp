<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Color'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Flowers'), ['controller' => 'Flowers', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Flower'), ['controller' => 'Flowers', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="colors index large-9 medium-8 columns content">
    <h3><?= __('Colors') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('flower_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('red') ?></th>
                <th scope="col"><?= $this->Paginator->sort('green') ?></th>
                <th scope="col"><?= $this->Paginator->sort('blue') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($colors as $color): ?>
            <tr>
                <td><?= $this->Number->format($color->id) ?></td>
                <td><?= $color->has('flower') ? $this->Html->link($color->flower->id, ['controller' => 'Flowers', 'action' => 'view', $color->flower->id]) : '' ?></td>
                <td><?= h($color->red) ?></td>
                <td><?= h($color->green) ?></td>
                <td><?= h($color->blue) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $color->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $color->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $color->id], ['confirm' => __('Are you sure you want to delete # {0}?', $color->id)]) ?>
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
