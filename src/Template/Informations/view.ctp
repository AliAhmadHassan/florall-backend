<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Information'), ['action' => 'edit', $information->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Information'), ['action' => 'delete', $information->id], ['confirm' => __('Are you sure you want to delete # {0}?', $information->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Informations'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Information'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Information Types'), ['controller' => 'InformationTypes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Information Type'), ['controller' => 'InformationTypes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="informations view large-9 medium-8 columns content">
    <h3><?= h($information->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Information Type') ?></th>
            <td><?= $information->has('information_type') ? $this->Html->link($information->information_type->name, ['controller' => 'InformationTypes', 'action' => 'view', $information->information_type->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title Ptbr') ?></th>
            <td><?= h($information->title_ptbr) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Title En') ?></th>
            <td><?= h($information->title_en) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($information->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($information->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($information->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Descripton Ptbr') ?></h4>
        <?= $this->Text->autoParagraph(h($information->Descripton_ptbr)); ?>
    </div>
    <div class="row">
        <h4><?= __('Description En') ?></h4>
        <?= $this->Text->autoParagraph(h($information->Description_en)); ?>
    </div>
</div>
