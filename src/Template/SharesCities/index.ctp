<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Shares City'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New City'), ['controller' => 'Cities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="sharesCities index large-9 medium-8 columns content">
    <h3><?= __('Shares Cities') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('city_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('share_id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sharesCities as $sharesCity): ?>
            <tr>
                <td><?= $this->Number->format($sharesCity->id) ?></td>
                <td><?= $sharesCity->has('city') ? $this->Html->link($sharesCity->city->name, ['controller' => 'Cities', 'action' => 'view', $sharesCity->city->id]) : '' ?></td>
                <td><?= $sharesCity->has('share') ? $this->Html->link($sharesCity->share->id, ['controller' => 'Shares', 'action' => 'view', $sharesCity->share->id]) : '' ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $sharesCity->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $sharesCity->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $sharesCity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sharesCity->id)]) ?>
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
