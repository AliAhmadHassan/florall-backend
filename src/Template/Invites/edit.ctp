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
                ['action' => 'delete', $invite->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $invite->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Invites'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="invites form large-9 medium-8 columns content">
    <?= $this->Form->create($invite) ?>
    <fieldset>
        <legend><?= __('Edit Invite') ?></legend>
        <?php
            echo $this->Form->control('email');
            echo $this->Form->control('sended', ['empty' => true]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
