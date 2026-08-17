<h1>HOMEPAGE</h1>
<br>
<h2><?php echo $header; ?></h2>
<?php foreach($Items as $item):?>
<h3><?php echo $item['desig']?></h3>
<h4><?php echo $item['desc']?></h4>
<?php endforeach;?>
