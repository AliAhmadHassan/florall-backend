<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Share'), ['action' => 'edit', $share->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Share'), ['action' => 'delete', $share->id], ['confirm' => __('Are you sure you want to delete # {0}?', $share->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Shares'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Share'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Event Types'), ['controller' => 'EventTypes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Event Type'), ['controller' => 'EventTypes', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Sub Categories'), ['controller' => 'SubCategories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Sub Category'), ['controller' => 'SubCategories', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Flowers'), ['controller' => 'Flowers', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Flower'), ['controller' => 'Flowers', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Likes Shares'), ['controller' => 'LikesShares', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Likes Share'), ['controller' => 'LikesShares', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Shares Photos'), ['controller' => 'SharesPhotos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Shares Photo'), ['controller' => 'SharesPhotos', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New City'), ['controller' => 'Cities', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="shares view large-9 medium-8 columns content">
    <h3><?= h($share->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Page') ?></th>
            <td><?= $share->has('page') ? $this->Html->link($share->page->name, ['controller' => 'Pages', 'action' => 'view', $share->page->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Event Type') ?></th>
            <td><?= $share->has('event_type') ? $this->Html->link($share->event_type->name, ['controller' => 'EventTypes', 'action' => 'view', $share->event_type->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Sub Category') ?></th>
            <td><?= $share->has('sub_category') ? $this->Html->link($share->sub_category->name, ['controller' => 'SubCategories', 'action' => 'view', $share->sub_category->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Description') ?></th>
            <td><?= h($share->description) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Address') ?></th>
            <td><?= h($share->address) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Event Name') ?></th>
            <td><?= h($share->event_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Activity Area') ?></th>
            <td><?= h($share->activity_area) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Dt S') ?></th>
            <td><?= h($share->dt_s) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($share->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Spend From') ?></th>
            <td><?= $this->Number->format($share->spend_from) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Spend To') ?></th>
            <td><?= $this->Number->format($share->spend_to) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($share->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($share->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Donate') ?></th>
            <td><?= $share->donate ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lend') ?></th>
            <td><?= $share->lend ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $share->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Flowers') ?></h4>
        <?php if (!empty($share->flowers)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Share Id') ?></th>
                <th scope="col"><?= __('Share Upgrade') ?></th>
                <th scope="col"><?= __('Colors Flexible') ?></th>
                <th scope="col"><?= __('Hired Decorator') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($share->flowers as $flowers): ?>
            <tr>
                <td><?= h($flowers->id) ?></td>
                <td><?= h($flowers->share_id) ?></td>
                <td><?= h($flowers->share_upgrade) ?></td>
                <td><?= h($flowers->colors_flexible) ?></td>
                <td><?= h($flowers->hired_decorator) ?></td>
                <td><?= h($flowers->created) ?></td>
                <td><?= h($flowers->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Flowers', 'action' => 'view', $flowers->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Flowers', 'action' => 'edit', $flowers->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Flowers', 'action' => 'delete', $flowers->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flowers->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Likes Shares') ?></h4>
        <?php if (!empty($share->likes_shares)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Page Id') ?></th>
                <th scope="col"><?= __('Share Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($share->likes_shares as $likesShares): ?>
            <tr>
                <td><?= h($likesShares->id) ?></td>
                <td><?= h($likesShares->page_id) ?></td>
                <td><?= h($likesShares->share_id) ?></td>
                <td><?= h($likesShares->created) ?></td>
                <td><?= h($likesShares->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LikesShares', 'action' => 'view', $likesShares->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LikesShares', 'action' => 'edit', $likesShares->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LikesShares', 'action' => 'delete', $likesShares->id], ['confirm' => __('Are you sure you want to delete # {0}?', $likesShares->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Shares Photos') ?></h4>
        <?php if (!empty($share->shares_photos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Share Id') ?></th>
                <th scope="col"><?= __('PhotoPatch') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($share->shares_photos as $sharesPhotos): ?>
            <tr>
                <td><?= h($sharesPhotos->id) ?></td>
                <td><?= h($sharesPhotos->share_id) ?></td>
                <td><?= h($sharesPhotos->photoPatch) ?></td>
                <td><?= h($sharesPhotos->created) ?></td>
                <td><?= h($sharesPhotos->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'SharesPhotos', 'action' => 'view', $sharesPhotos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'SharesPhotos', 'action' => 'edit', $sharesPhotos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'SharesPhotos', 'action' => 'delete', $sharesPhotos->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sharesPhotos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Publicities') ?></h4>
        <?php if (!empty($share->publicities)): ?>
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
            <?php foreach ($share->publicities as $publicities): ?>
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
    <div class="related">
        <h4><?= __('Related Cities') ?></h4>
        <?php if (!empty($share->cities)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('State Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($share->cities as $cities): ?>
            <tr>
                <td><?= h($cities->id) ?></td>
                <td><?= h($cities->state_id) ?></td>
                <td><?= h($cities->name) ?></td>
                <td><?= h($cities->created) ?></td>
                <td><?= h($cities->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Cities', 'action' => 'view', $cities->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Cities', 'action' => 'edit', $cities->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Cities', 'action' => 'delete', $cities->id], ['confirm' => __('Are you sure you want to delete # {0}?', $cities->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
