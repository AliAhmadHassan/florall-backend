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
                ['action' => 'delete', $likesPanel->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $likesPanel->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['controller' => 'Panels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel'), ['controller' => 'Panels', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="likesPanels form large-9 medium-8 columns content">
    <?= $this->Form->create($likesPanel) ?>
    <fieldset>
        <legend><?= __('Edit Likes Panel') ?></legend>
        <?php
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
