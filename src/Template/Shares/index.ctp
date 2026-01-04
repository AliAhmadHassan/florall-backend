<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Share'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Event Types'), ['controller' => 'EventTypes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Event Type'), ['controller' => 'EventTypes', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Sub Categories'), ['controller' => 'SubCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sub Category'), ['controller' => 'SubCategories', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Flowers'), ['controller' => 'Flowers', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Flower'), ['controller' => 'Flowers', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Shares'), ['controller' => 'LikesShares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Share'), ['controller' => 'LikesShares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares Photos'), ['controller' => 'SharesPhotos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Shares Photo'), ['controller' => 'SharesPhotos', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New City'), ['controller' => 'Cities', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="shares index large-9 medium-8 columns content">
    <h3><?= __('Shares') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('page_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('eventType_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('subCategory_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('description') ?></th>
                <th scope="col"><?= $this->Paginator->sort('address') ?></th>
                <th scope="col"><?= $this->Paginator->sort('event_name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('activity_area') ?></th>
                <th scope="col"><?= $this->Paginator->sort('spend_from') ?></th>
                <th scope="col"><?= $this->Paginator->sort('spend_to') ?></th>
                <th scope="col"><?= $this->Paginator->sort('donate') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lend') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col"><?= $this->Paginator->sort('dt_s') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($shares as $share): ?>
            <tr>
                <td><?= $this->Number->format($share->id) ?></td>
                <td><?= $share->has('page') ? $this->Html->link($share->page->name, ['controller' => 'Pages', 'action' => 'view', $share->page->id]) : '' ?></td>
                <td><?= $share->has('event_type') ? $this->Html->link($share->event_type->name, ['controller' => 'EventTypes', 'action' => 'view', $share->event_type->id]) : '' ?></td>
                <td><?= $share->has('sub_category') ? $this->Html->link($share->sub_category->name, ['controller' => 'SubCategories', 'action' => 'view', $share->sub_category->id]) : '' ?></td>
                <td><?= h($share->description) ?></td>
                <td><?= h($share->address) ?></td>
                <td><?= h($share->event_name) ?></td>
                <td><?= h($share->activity_area) ?></td>
                <td><?= $this->Number->format($share->spend_from) ?></td>
                <td><?= $this->Number->format($share->spend_to) ?></td>
                <td><?= h($share->donate) ?></td>
                <td><?= h($share->lend) ?></td>
                <td><?= h($share->created) ?></td>
                <td><?= h($share->modified) ?></td>
                <td><?= h($share->active) ?></td>
                <td><?= h($share->dt_s) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $share->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $share->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $share->id], ['confirm' => __('Are you sure you want to delete # {0}?', $share->id)]) ?>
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
