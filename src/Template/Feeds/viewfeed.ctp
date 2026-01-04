<?php
/**
  * @var \App\View\AppView $this
  */
?>


<table border="1">
	<tr>
		<td rowspan="2"><img src="http://<?= $_SERVER['SERVER_NAME']."/florall/".str_replace("{0}", "original", h($feed->file_patch)) ?>" /></td>
		<td style="    height: 85px;"><img src="http://<?= $_SERVER['SERVER_NAME']."/florall/".str_replace("{0}", "perfil", h($feed->page->photo_patch)) ?>" /><?= h($feed->page->name) ?></td>
	</tr>
	<tr>
		<td><?= h($feed->title) ?></td>
	</tr>	
</table>
