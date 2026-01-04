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
                ['action' => 'delete', $flower->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $flower->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Flowers'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Colors'), ['controller' => 'Colors', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Color'), ['controller' => 'Colors', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="flowers form large-9 medium-8 columns content">
    <?= $this->Form->create($flower) ?>
    <fieldset>
        <legend><?= __('Edit Flower') ?></legend>
        <?php
            echo $this->Form->control('share_id', ['options' => $shares]);
            echo $this->Form->control('share_upgrade');
            echo $this->Form->control('colors_flexible');
            echo $this->Form->control('hired_decorator');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
