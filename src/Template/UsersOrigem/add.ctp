<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Users Origem'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="usersOrigem form large-9 medium-8 columns content">
    <?= $this->Form->create($usersOrigem) ?>
    <fieldset>
        <legend><?= __('Add Users Origem') ?></legend>
        <?php
            echo $this->Form->control('name');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
