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
                ['action' => 'delete', $advert->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $advert->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Adverts'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Publicities Adverts'), ['controller' => 'PublicitiesAdverts', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Publicities Advert'), ['controller' => 'PublicitiesAdverts', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="adverts form large-9 medium-8 columns content">
    <?= $this->Form->create($advert) ?>
    <fieldset>
        <legend><?= __('Edit Advert') ?></legend>
        <?php
            echo $this->Form->control('image_patch');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
