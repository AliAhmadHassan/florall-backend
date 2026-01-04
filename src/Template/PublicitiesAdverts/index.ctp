<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Adverts'), ['controller' => 'Adverts', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Advert'), ['controller' => 'Adverts', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicitiesAdverts index large-9 medium-8 columns content">
    <h3><?= __('Publicities Adverts') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('publicity_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('advert_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicitiesAdverts as $publicitiesAdvert): ?>
            <tr>
                <td><?= $this->Number->format($publicitiesAdvert->id) ?></td>
                <td><?= $publicitiesAdvert->has('publicity') ? $this->Html->link($publicitiesAdvert->publicity->id, ['controller' => 'Publicities', 'action' => 'view', $publicitiesAdvert->publicity->id]) : '' ?></td>
                <td><?= $publicitiesAdvert->has('advert') ? $this->Html->link($publicitiesAdvert->advert->id, ['controller' => 'Adverts', 'action' => 'view', $publicitiesAdvert->advert->id]) : '' ?></td>
                <td><?= h($publicitiesAdvert->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $publicitiesAdvert->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $publicitiesAdvert->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $publicitiesAdvert->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesAdvert->id)]) ?>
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
