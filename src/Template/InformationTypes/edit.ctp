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
                ['action' => 'delete', $informationType->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $informationType->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Information Types'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="informationTypes form large-9 medium-8 columns content">
    <?= $this->Form->create($informationType) ?>
    <fieldset>
        <legend><?= __('Edit Information Type') ?></legend>
        <?php
            echo $this->Form->control('name');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
