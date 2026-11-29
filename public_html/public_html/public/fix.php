<?php
$targetFolder = __DIR__ . '/../storage/app/public';
$linkFolder = __DIR__ . '/storage';

// 1. Remove the broken Windows shortcut or folder
if (file_exists($linkFolder) || is_link($linkFolder)) {
    if (is_link($linkFolder)) {
        unlink($linkFolder);
        echo "Removed old broken link.<br>";
    } else if (is_dir($linkFolder)) {
        rename($linkFolder, $linkFolder . '_backup_' . time());
        echo "Renamed blocking folder.<br>";
    }
}

// 2. Create the proper Linux symlink
if(symlink($targetFolder, $linkFolder)) {
    echo '<h3>Success! The correct Linux symlink was created.</h3><p>Refresh your admin panel, the images should now load perfectly!</p>';
} else {
    echo '<h3>Failed.</h3>';
}
