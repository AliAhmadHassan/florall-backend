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
                ['action' => 'delete', $publicity->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $publicity->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['action' => 'index']) ?></li>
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
<div class="publicities form large-9 medium-8 columns content">
    <?= $this->Form->create($publicity) ?>
    <fieldset>
        <legend><?= __('Edit Publicity') ?></legend>
        <?php
            echo $this->Form->control('business_id', ['options' => $pages]);
            echo $this->Form->control('publicity_start', ['empty' => true]);
            echo $this->Form->control('publicity_end', ['empty' => true]);
            echo $this->Form->control('quota');
            echo $this->Form->control('feeds._ids', ['options' => $feeds]);
            echo $this->Form->control('shares._ids', ['options' => $shares]);
            echo $this->Form->control('stories._ids', ['options' => $stories]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
