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
                ['action' => 'delete', $landpageContact->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $landpageContact->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Landpage Contacts'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="landpageContacts form large-9 medium-8 columns content">
    <?= $this->Form->create($landpageContact) ?>
    <fieldset>
        <legend><?= __('Edit Landpage Contact') ?></legend>
        <?php
            echo $this->Form->control('name');
            echo $this->Form->control('whereIdFrom');
            echo $this->Form->control('eMail');
            echo $this->Form->control('message');
            echo $this->Form->control('readed', ['empty' => true]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
