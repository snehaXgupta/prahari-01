<?php
require __DIR__ . '/vendor/autoload.php';

if (trait_exists('Laravel\Sanctum\HasApiTokens')) {
    echo "Trait exists!\n";
} else {
    echo "Trait NOT found!\n";
}
