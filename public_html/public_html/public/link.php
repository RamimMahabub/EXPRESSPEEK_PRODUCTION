<?php
$targetFolder = __DIR__ . '/../storage/app/public';
$linkFolder = __DIR__ . '/storage';

if(symlink($targetFolder, $linkFolder)) {
    echo 'Symlink successfully created!';
} else {
    echo 'Symlink failed or already exists.';
}
