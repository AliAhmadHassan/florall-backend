<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Likes Feed'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="likesFeeds index large-9 medium-8 columns content">
    <h3><?= __('Likes Feeds') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('feed_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($likesFeeds as $likesFeed): ?>
            <tr>
                <td><?= $this->Number->format($likesFeed->id) ?></td>
                <td><?= $likesFeed->has('page') ? $this->Html->link($likesFeed->page->name, ['controller' => 'Pages', 'action' => 'view', $likesFeed->page->id]) : '' ?></td>
                <td><?= $likesFeed->has('feed') ? $this->Html->link($likesFeed->feed->title, ['controller' => 'Feeds', 'action' => 'view', $likesFeed->feed->id]) : '' ?></td>
                <td><?= h($likesFeed->created) ?></td>
                <td><?= h($likesFeed->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $likesFeed->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $likesFeed->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $likesFeed->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesFeed->id)]) ?>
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
