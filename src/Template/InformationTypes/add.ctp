<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Information Types'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="informationTypes form large-9 medium-8 columns content">
    <?= $this->Form->create($informationType) ?>
    <fieldset>
        <legend><?= __('Add Information Type') ?></legend>
        <?php
            echo $this->Form->control('name');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
