<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Story'), ['action' => 'edit', $story->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Story'), ['action' => 'delete', $story->id], ['confirm' => __('Are you sure you want to delete # {0}?', $story->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Stories'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Story'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="stories view large-9 medium-8 columns content">
    <h3><?= h($story->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $story->has('page') ? $this->Html->link($story->page->name, ['controller' => 'Pages', 'action' => 'view', $story->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($story->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($story->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($story->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($story->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Publicities') ?></h4>
        <?php if (!empty($story->publicities)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Business Id') ?></th>
                <th scope="col"><?= __('Publicity Start') ?></th>
                <th scope="col"><?= __('Publicity End') ?></th>
                <th scope="col"><?= __('Quota') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($story->publicities as $publicities): ?>
            <tr>
                <td><?= h($publicities->id) ?></td>
                <td><?= h($publicities->business_id) ?></td>
                <td><?= h($publicities->publicity_start) ?></td>
                <td><?= h($publicities->publicity_end) ?></td>
                <td><?= h($publicities->quota) ?></td>
                <td><?= h($publicities->created) ?></td>
                <td><?= h($publicities->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Publicities', 'action' => 'view', $publicities->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Publicities', 'action' => 'edit', $publicities->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Publicities', 'action' => 'delete', $publicities->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicities->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
