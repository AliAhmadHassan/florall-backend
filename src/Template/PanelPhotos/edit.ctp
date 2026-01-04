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
                ['action' => 'delete', $panelPhoto->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $panelPhoto->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="panelPhotos form large-9 medium-8 columns content">
    <?= $this->Form->create($panelPhoto) ?>
    <fieldset>
        <legend><?= __('Edit Panel Photo') ?></legend>
        <?php
            echo $this->Form->control('panel_id', ['options' => $panels]);
            echo $this->Form->control('photo_patch');
            echo $this->Form->control('active');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
