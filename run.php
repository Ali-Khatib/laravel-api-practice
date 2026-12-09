<?php

require __DIR__.'/vendor/autoload.php';

use App\Players;

$csv = file_get_contents(__DIR__.'/Players.csv');

$parser = new Players;

$result = $parser->parse($csv);

print_r($result);
