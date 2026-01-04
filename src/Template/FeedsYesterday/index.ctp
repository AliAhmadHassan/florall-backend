<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Feeds Yesterday'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="feedsYesterday index large-9 medium-8 columns content">
    <h3><?= __('Feeds Yesterday') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('feed_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($feedsYesterday as $feedsYesterday): ?>
            <tr>
                <td><?= $this->Number->format($feedsYesterday->id) ?></td>
                <td><?= $feedsYesterday->has('feed') ? $this->Html->link($feedsYesterday->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsYesterday->feed->id]) : '' ?></td>
                <td><?= $feedsYesterday->has('page') ? $this->Html->link($feedsYesterday->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsYesterday->page->id]) : '' ?></td>
                <td><?= h($feedsYesterday->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $feedsYesterday->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $feedsYesterday->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $feedsYesterday->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsYesterday->id)]) ?>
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
