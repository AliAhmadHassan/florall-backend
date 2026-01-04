<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Panel Topic'), ['action' => 'add']) ?></li>
    </ul>
</nav>
<div class="panelTopics index large-9 medium-8 columns content">
    <h3><?= __('Panel Topics') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($panelTopics as $panelTopic): ?>
            <tr>
                <td><?= $this->Number->format($panelTopic->id) ?></td>
                <td><?= h($panelTopic->title) ?></td>
                <td><?= h($panelTopic->active) ?></td>
                <td><?= h($panelTopic->created) ?></td>
                <td><?= h($panelTopic->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $panelTopic->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $panelTopic->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $panelTopic->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panelTopic->id)]) ?>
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
