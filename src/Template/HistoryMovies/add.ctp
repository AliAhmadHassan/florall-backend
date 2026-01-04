<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List History Movies'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Stories'), ['controller' => 'Stories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Story'), ['controller' => 'Stories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="historyMovies form large-9 medium-8 columns content">
    <?= $this->Form->create($historyMovie) ?>
    <fieldset>
        <legend><?= __('Add History Movie') ?></legend>
        <?php
            echo $this->Form->control('history_id', ['options' => $stories]);
            echo $this->Form->control('title');
            echo $this->Form->control('movie_patch');
            echo $this->Form->control('active');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
