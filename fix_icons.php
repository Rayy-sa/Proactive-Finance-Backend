<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$categories = App\Models\Category::all();
foreach($categories as $c) {
    if ($c->name == 'Gaji') $c->icon = '💰';
    elseif ($c->name == 'Makanan') $c->icon = '🍔';
    elseif ($c->name == 'Transportasi') $c->icon = '🚗';
    elseif ($c->name == 'Hiburan') $c->icon = '🎬';
    elseif ($c->name == 'Belanja') $c->icon = '🛍️';
    else {
        if (!$c->icon) $c->icon = '📦';
    }
    $c->save();
}
echo "Done\n";
