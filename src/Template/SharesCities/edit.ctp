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
                ['action' => 'delete', $sharesCity->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $sharesCity->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Shares Cities'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New City'), ['controller' => 'Cities', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="sharesCities form large-9 medium-8 columns content">
    <?= $this->Form->create($sharesCity) ?>
    <fieldset>
        <legend><?= __('Edit Shares City') ?></legend>
        <?php
            echo $this->Form->control('city_id', ['options' => $cities]);
            echo $this->Form->control('share_id', ['options' => $shares]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
