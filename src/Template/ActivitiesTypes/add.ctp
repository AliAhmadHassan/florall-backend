<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Activities Types'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="activitiesTypes form large-9 medium-8 columns content">
    <?= $this->Form->create($activitiesType) ?>
    <fieldset>
        <legend><?= __('Add Activities Type') ?></legend>
        <?php
            echo $this->Form->control('title');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
