<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Flower'), ['action' => 'edit', $flower->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Flower'), ['action' => 'delete', $flower->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flower->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Flowers'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Flower'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Colors'), ['controller' => 'Colors', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Color'), ['controller' => 'Colors', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="flowers view large-9 medium-8 columns content">
    <h3><?= h($flower->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Share') ?></th>
            <td><?= $flower->has('share') ? $this->Html->link($flower->share->id, ['controller' => 'Shares', 'action' => 'view', $flower->share->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($flower->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($flower->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($flower->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Share Upgrade') ?></th>
            <td><?= $flower->share_upgrade ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Colors Flexible') ?></th>
            <td><?= $flower->colors_flexible ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Hired Decorator') ?></th>
            <td><?= $flower->hired_decorator ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Colors') ?></h4>
        <?php if (!empty($flower->colors)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Flower Id') ?></th>
                <th scope="col"><?= __('Red') ?></th>
                <th scope="col"><?= __('Green') ?></th>
                <th scope="col"><?= __('Blue') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($flower->colors as $colors): ?>
            <tr>
                <td><?= h($colors->id) ?></td>
                <td><?= h($colors->flower_id) ?></td>
                <td><?= h($colors->red) ?></td>
                <td><?= h($colors->green) ?></td>
                <td><?= h($colors->blue) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Colors', 'action' => 'view', $colors->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Colors', 'action' => 'edit', $colors->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Colors', 'action' => 'delete', $colors->id], ['confirm' => __('Are you sure you want to delete # {0}?', $colors->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
