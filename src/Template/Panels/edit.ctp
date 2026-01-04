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
                ['action' => 'delete', $panel->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $panel->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Panels'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Pages'), ['controller' => 'Pages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Page'), ['controller' => 'Pages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panel Topics'), ['controller' => 'PanelTopics', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel Topic'), ['controller' => 'PanelTopics', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Likes Panels'), ['controller' => 'LikesPanels', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Likes Panel'), ['controller' => 'LikesPanels', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Panel Photos'), ['controller' => 'PanelPhotos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Panel Photo'), ['controller' => 'PanelPhotos', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="panels form large-9 medium-8 columns content">
    <?= $this->Form->create($panel) ?>
    <fieldset>
        <legend><?= __('Edit Panel') ?></legend>
        <?php
            echo $this->Form->control('page_id', ['options' => $pages]);
            echo $this->Form->control('PanelTopic_id', ['options' => $panelTopics]);
            echo $this->Form->control('title');
            echo $this->Form->control('description');
            echo $this->Form->control('privated');
            echo $this->Form->control('active');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
