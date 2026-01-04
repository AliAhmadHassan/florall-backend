<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Comments Share'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="commentsShares index large-9 medium-8 columns content">
    <h3><?= __('Comments Shares') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('shares_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('description') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commentsShares as $commentsShare): ?>
            <tr>
                <td><?= $this->Number->format($commentsShare->id) ?></td>
                <td><?= $commentsShare->has('page') ? $this->Html->link($commentsShare->page->name, ['controller' => 'Pages', 'action' => 'view', $commentsShare->page->id]) : '' ?></td>
                <td><?= $commentsShare->has('share') ? $this->Html->link($commentsShare->share->id, ['controller' => 'Shares', 'action' => 'view', $commentsShare->share->id]) : '' ?></td>
                <td><?= h($commentsShare->created) ?></td>
                <td><?= h($commentsShare->modified) ?></td>
                <td><?= h($commentsShare->description) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $commentsShare->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $commentsShare->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $commentsShare->id], ['confirm' => __('Are you sure you want to delete # {0}?', $commentsShare->id)]) ?>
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
