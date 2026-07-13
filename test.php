<?php
$c = App\Models\Project\Client::first();
echo "Client image: " . ($c ? $c->image : 'null') . "\n";
$p = App\Models\Project\Partner::first();
echo "Partner image: " . ($p ? $p->image : 'null') . "\n";
