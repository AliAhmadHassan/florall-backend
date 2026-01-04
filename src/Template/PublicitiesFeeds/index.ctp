<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Publicities Feed'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicitiesFeeds index large-9 medium-8 columns content">
    <h3><?= __('Publicities Feeds') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('feed_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicitiesFeeds as $publicitiesFeed): ?>
            <tr>
                <td><?= $this->Number->format($publicitiesFeed->id) ?></td>
                <td><?= $publicitiesFeed->has('publicity') ? $this->Html->link($publicitiesFeed->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesFeed->publicity->id]) : '' ?></td>
                <td><?= $publicitiesFeed->has('feed') ? $this->Html->link($publicitiesFeed->feed->title, ['controller' => 'Feeds', 'action' => 'view', $publicitiesFeed->feed->id]) : '' ?></td>
                <td><?= h($publicitiesFeed->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $publicitiesFeed->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $publicitiesFeed->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $publicitiesFeed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesFeed->id)]) ?>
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
