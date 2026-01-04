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
                ['action' => 'delete', $publicitiesShare->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $publicitiesShare->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Publicities Shares'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Publicities'), ['controller' => 'Publicities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicity'), ['controller' => 'Publicities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="publicitiesShares form large-9 medium-8 columns content">
    <?= $this->Form->create($publicitiesShare) ?>
    <fieldset>
        <legend><?= __('Edit Publicities Share') ?></legend>
        <?php
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
