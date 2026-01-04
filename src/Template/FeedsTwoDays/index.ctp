<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Feeds Two Day'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="feedsTwoDays index large-9 medium-8 columns content">
    <h3><?= __('Feeds Two Days') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('feed_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($feedsTwoDays as $feedsTwoDay): ?>
            <tr>
                <td><?= $this->Number->format($feedsTwoDay->id) ?></td>
                <td><?= $feedsTwoDay->has('page') ? $this->Html->link($feedsTwoDay->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsTwoDay->page->id]) : '' ?></td>
                <td><?= $feedsTwoDay->has('feed') ? $this->Html->link($feedsTwoDay->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsTwoDay->feed->id]) : '' ?></td>
                <td><?= h($feedsTwoDay->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $feedsTwoDay->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $feedsTwoDay->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $feedsTwoDay->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsTwoDay->id)]) ?>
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
