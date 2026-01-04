<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Panel'), ['action' => 'edit', $panel->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Panel'), ['action' => 'delete', $panel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panel->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Panels'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panel Topics'), ['controller' => 'PanelTopics', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel Topic'), ['controller' => 'PanelTopics', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['controller' => 'LikesPanels', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['controller' => 'LikesPanels', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['controller' => 'PanelPhotos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['controller' => 'PanelPhotos', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="panels view large-9 medium-8 columns content">
    <h3><?= h($panel->title) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $panel->has('page') ? $this->Html->link($panel->page->name, ['controller' => 'Pages', 'action' => 'view', $panel->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Panel Topic') ?></th>
            <td><?= $panel->has('panel_topic') ? $this->Html->link($panel->panel_topic->title, ['controller' => 'PanelTopics', 'action' => 'view', $panel->panel_topic->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title') ?></th>
            <td><?= h($panel->title) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Description') ?></th>
            <td><?= h($panel->description) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($panel->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($panel->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($panel->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Privated') ?></th>
            <td><?= $panel->privated ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $panel->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Likes Panels') ?></h4>
        <?php if (!empty($panel->likes_panels)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Panel Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($panel->likes_panels as $likesPanels): ?>
            <tr>
                <td><?= h($likesPanels->id) ?></td>
                <td><?= h($likesPanels->page_id) ?></td>
                <td><?= h($likesPanels->panel_id) ?></td>
                <td><?= h($likesPanels->created) ?></td>
                <td><?= h($likesPanels->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesPanels', 'action' => 'view', $likesPanels->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesPanels', 'action' => 'edit', $likesPanels->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesPanels', 'action' => 'delete', $likesPanels->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanels->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Panel Photos') ?></h4>
        <?php if (!empty($panel->panel_photos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Panel Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Photo Patch') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($panel->panel_photos as $panelPhotos): ?>
            <tr>
                <td><?= h($panelPhotos->id) ?></td>
                <td><?= h($panelPhotos->panel_id) ?></td>
                <td><?= h($panelPhotos->created) ?></td>
                <td><?= h($panelPhotos->modified) ?></td>
                <td><?= h($panelPhotos->photo_patch) ?></td>
                <td><?= h($panelPhotos->active) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'PanelPhotos', 'action' => 'view', $panelPhotos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'PanelPhotos', 'action' => 'edit', $panelPhotos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'PanelPhotos', 'action' => 'delete', $panelPhotos->id], ['confirm' => __('Are you sure you want to delete # {0}?', $panelPhotos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
