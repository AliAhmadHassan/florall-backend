<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities Adverts'), ['controller' => 'PublicitiesAdverts', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['controller' => 'PublicitiesAdverts', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicities index large-9 medium-8 columns content">
    <h3><?= __('Publicities') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('business_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_start') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_end') ?></th>
                <th scope="col"><?= $this->Paginator->sort('quota') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicities as $publicity): ?>
            <tr>
                <td><?= $this->Number->format($publicity->id) ?></td>
                <td><?= $publicity->has('page') ? $this->Html->link($publicity->page->name, ['controller' => 'Pages', 'action' => 'view', $publicity->page->id]) : '' ?></td>
                <td><?= h($publicity->publicity_start) ?></td>
                <td><?= h($publicity->publicity_end) ?></td>
                <td><?= $this->Number->format($publicity->quota) ?></td>
                <td><?= h($publicity->created) ?></td>
                <td><?= h($publicity->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $publicity->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $publicity->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $publicity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicity->id)]) ?>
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
