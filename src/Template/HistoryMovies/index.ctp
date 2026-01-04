<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New History Movie'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="historyMovies index large-9 medium-8 columns content">
    <h3><?= __('History Movies') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('history_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('title') ?></th>
                <th scope="col"><?= $this->Paginator->sort('movie_patch') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historyMovies as $historyMovie): ?>
            <tr>
                <td><?= $this->Number->format($historyMovie->id) ?></td>
                <td><?= $historyMovie->has('story') ? $this->Html->link($historyMovie->story->title, ['controller' => 'Stories', 'action' => 'view', $historyMovie->story->id]) : '' ?></td>
                <td><?= h($historyMovie->title) ?></td>
                <td><?= h($historyMovie->movie_patch) ?></td>
                <td><?= h($historyMovie->created) ?></td>
                <td><?= h($historyMovie->modified) ?></td>
                <td><?= h($historyMovie->active) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $historyMovie->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $historyMovie->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $historyMovie->id], ['confirm' => __('Are you sure you want to delete # {0}?', $historyMovie->id)]) ?>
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
