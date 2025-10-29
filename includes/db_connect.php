<?php
function getUsers() {
    $file = __DIR__ . '/../data/users.json';
    
    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    return json_decode($json, true);
}
?>
