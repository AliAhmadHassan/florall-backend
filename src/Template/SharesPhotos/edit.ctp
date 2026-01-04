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
                ['action' => 'delete', $sharesPhoto->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $sharesPhoto->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Shares Photos'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Shares'), ['controller' => 'Shares', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Share'), ['controller' => 'Shares', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="sharesPhotos form large-9 medium-8 columns content">
    <?= $this->Form->create($sharesPhoto) ?>
    <fieldset>
        <legend><?= __('Edit Shares Photo') ?></legend>
        <?php
            echo $this->Form->control('share_id', ['options' => $shares]);
            echo $this->Form->control('photoPatch');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
