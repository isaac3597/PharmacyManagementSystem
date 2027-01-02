<?php
if(PHP_SAPI!=='cli')exit;
$_SERVER['SCRIPT_NAME']='/';
require __DIR__.'/app/config.php';require __DIR__.'/app/features.php';
backup($pdo);
