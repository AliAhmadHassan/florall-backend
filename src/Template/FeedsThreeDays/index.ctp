<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Feeds Three Day'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="feedsThreeDays index large-9 medium-8 columns content">
    <h3><?= __('Feeds Three Days') ?></h3>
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
            <?php foreach ($feedsThreeDays as $feedsThreeDay): ?>
            <tr>
                <td><?= $this->Number->format($feedsThreeDay->id) ?></td>
                <td><?= $feedsThreeDay->has('page') ? $this->Html->link($feedsThreeDay->page->name, ['controller' => 'Pages', 'action' => 'view', $feedsThreeDay->page->id]) : '' ?></td>
                <td><?= $feedsThreeDay->has('feed') ? $this->Html->link($feedsThreeDay->feed->title, ['controller' => 'Feeds', 'action' => 'view', $feedsThreeDay->feed->id]) : '' ?></td>
                <td><?= h($feedsThreeDay->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $feedsThreeDay->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $feedsThreeDay->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $feedsThreeDay->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feedsThreeDay->id)]) ?>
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
