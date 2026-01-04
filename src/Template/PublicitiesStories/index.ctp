<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Publicities Story'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicitiesStories index large-9 medium-8 columns content">
    <h3><?= __('Publicities Stories') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('storie_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicitiesStories as $publicitiesStory): ?>
            <tr>
                <td><?= $this->Number->format($publicitiesStory->id) ?></td>
                <td><?= $publicitiesStory->has('publicity') ? $this->Html->link($publicitiesStory->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesStory->publicity->id]) : '' ?></td>
                <td><?= $publicitiesStory->has('story') ? $this->Html->link($publicitiesStory->story->title, ['controller' => 'Stories', 'action' => 'view', $publicitiesStory->story->id]) : '' ?></td>
                <td><?= h($publicitiesStory->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $publicitiesStory->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $publicitiesStory->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $publicitiesStory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesStory->id)]) ?>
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
