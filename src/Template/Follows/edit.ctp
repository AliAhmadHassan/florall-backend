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
                ['action' => 'delete', $follow->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $follow->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Follows'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Follows'), ['controller' => 'Follows', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Follow'), ['controller' => 'Follows', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="follows form large-9 medium-8 columns content">
    <?= $this->Form->create($follow) ?>
    <fieldset>
        <legend><?= __('Edit Follow') ?></legend>
        <?php
            echo $this->Form->control('follows_id', ['options' => $follows]);
            echo $this->Form->control('page_id', ['options' => $pages]);
            echo $this->Form->control('accepted');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
