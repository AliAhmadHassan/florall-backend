<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Publicity'), ['action' => 'edit', $publicity->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Publicity'), ['action' => 'delete', $publicity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicity->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities Adverts'), ['controller' => 'PublicitiesAdverts', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['controller' => 'PublicitiesAdverts', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Feeds'), ['controller' => 'Feeds', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Feed'), ['controller' => 'Feeds', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="publicities view large-9 medium-8 columns content">
    <h3><?= h($publicity->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $publicity->has('page') ? $this->Html->link($publicity->page->name, ['controller' => 'Pages', 'action' => 'view', $publicity->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($publicity->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Quota') ?></th>
            <td><?= $this->Number->format($publicity->quota) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Publicity Start') ?></th>
            <td><?= h($publicity->publicity_start) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Publicity End') ?></th>
            <td><?= h($publicity->publicity_end) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($publicity->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($publicity->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Publicities Adverts') ?></h4>
        <?php if (!empty($publicity->publicities_adverts)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Publicity Id') ?></th>
                <th scope="col"><?= __('Advert Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($publicity->publicities_adverts as $publicitiesAdverts): ?>
            <tr>
                <td><?= h($publicitiesAdverts->id) ?></td>
                <td><?= h($publicitiesAdverts->publicity_id) ?></td>
                <td><?= h($publicitiesAdverts->advert_id) ?></td>
                <td><?= h($publicitiesAdverts->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'PublicitiesAdverts', 'action' => 'view', $publicitiesAdverts->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'PublicitiesAdverts', 'action' => 'edit', $publicitiesAdverts->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'PublicitiesAdverts', 'action' => 'delete', $publicitiesAdverts->id], ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesAdverts->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Feeds') ?></h4>
        <?php if (!empty($publicity->feeds)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('File Patch') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($publicity->feeds as $feeds): ?>
            <tr>
                <td><?= h($feeds->id) ?></td>
                <td><?= h($feeds->page_id) ?></td>
                <td><?= h($feeds->title) ?></td>
                <td><?= h($feeds->file_patch) ?></td>
                <td><?= h($feeds->active) ?></td>
                <td><?= h($feeds->created) ?></td>
                <td><?= h($feeds->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Feeds', 'action' => 'view', $feeds->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Feeds', 'action' => 'edit', $feeds->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Feeds', 'action' => 'delete', $feeds->id], ['confirm' => __('Are you sure you want to delete # {0}?', $feeds->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Shares') ?></h4>
        <?php if (!empty($publicity->shares)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('EventType Id') ?></th>
                <th scope="col"><?= __('SubCategory Id') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Address') ?></th>
                <th scope="col"><?= __('Event Name') ?></th>
                <th scope="col"><?= __('Activity Area') ?></th>
                <th scope="col"><?= __('Spend From') ?></th>
                <th scope="col"><?= __('Spend To') ?></th>
                <th scope="col"><?= __('Donate') ?></th>
                <th scope="col"><?= __('Lend') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Dt S') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($publicity->shares as $shares): ?>
            <tr>
                <td><?= h($shares->id) ?></td>
                <td><?= h($shares->page_id) ?></td>
                <td><?= h($shares->eventType_id) ?></td>
                <td><?= h($shares->subCategory_id) ?></td>
                <td><?= h($shares->description) ?></td>
                <td><?= h($shares->address) ?></td>
                <td><?= h($shares->event_name) ?></td>
                <td><?= h($shares->activity_area) ?></td>
                <td><?= h($shares->spend_from) ?></td>
                <td><?= h($shares->spend_to) ?></td>
                <td><?= h($shares->donate) ?></td>
                <td><?= h($shares->lend) ?></td>
                <td><?= h($shares->created) ?></td>
                <td><?= h($shares->modified) ?></td>
                <td><?= h($shares->active) ?></td>
                <td><?= h($shares->dt_s) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Shares', 'action' => 'view', $shares->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Shares', 'action' => 'edit', $shares->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Shares', 'action' => 'delete', $shares->id], ['confirm' => __('Are you sure you want to delete # {0}?', $shares->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Stories') ?></h4>
        <?php if (!empty($publicity->stories)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($publicity->stories as $stories): ?>
            <tr>
                <td><?= h($stories->id) ?></td>
                <td><?= h($stories->page_id) ?></td>
                <td><?= h($stories->title) ?></td>
                <td><?= h($stories->created) ?></td>
                <td><?= h($stories->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Stories', 'action' => 'view', $stories->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Stories', 'action' => 'edit', $stories->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Stories', 'action' => 'delete', $stories->id], ['confirm' => __('Are you sure you want to delete # {0}?', $stories->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
