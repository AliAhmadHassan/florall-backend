<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $share->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $share->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['action' => 'index']) ?></li>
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
<div class="shares form large-9 medium-8 columns content">
    <?= $this->Form->create($share) ?>
    <fieldset>
        <legend><?= __('Edit Share') ?></legend>
        <?php
            echo $this->Form->control('page_id', ['options' => $pages]);
            echo $this->Form->control('eventType_id', ['options' => $eventTypes]);
            echo $this->Form->control('subCategory_id', ['options' => $subCategories]);
            echo $this->Form->control('description');
            echo $this->Form->control('address');
            echo $this->Form->control('event_name');
            echo $this->Form->control('activity_area');
            echo $this->Form->control('spend_from');
            echo $this->Form->control('spend_to');
            echo $this->Form->control('donate');
            echo $this->Form->control('lend');
            echo $this->Form->control('active');
            echo $this->Form->control('dt_s');
            echo $this->Form->control('publicities._ids', ['options' => $publicities]);
            echo $this->Form->control('cities._ids', ['options' => $cities]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
