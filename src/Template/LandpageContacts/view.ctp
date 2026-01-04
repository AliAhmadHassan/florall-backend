<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Landpage Contact'), ['action' => 'edit', $landpageContact->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Landpage Contact'), ['action' => 'delete', $landpageContact->id], ['confirm' => __('Are you sure you want to delete # {0}?', $landpageContact->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Landpage Contacts'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Landpage Contact'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="landpageContacts view large-9 medium-8 columns content">
    <h3><?= h($landpageContact->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($landpageContact->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('WhereIdFrom') ?></th>
            <td><?= h($landpageContact->whereIdFrom) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('EMail') ?></th>
            <td><?= h($landpageContact->eMail) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Message') ?></th>
            <td><?= h($landpageContact->message) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($landpageContact->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($landpageContact->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Readed') ?></th>
            <td><?= h($landpageContact->readed) ?></td>
        </tr>
    </table>
</div>
