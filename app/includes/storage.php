<?php

function storagePath(string $file): string {
    return __DIR__ . '/../data/' . $file;
}

function readJson(string $file, $default) {
    $path = storagePath($file);
    if (!file_exists($path)) return $default;
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    return $data === null ? $default : $data;
}

function writeJson(string $file, $data): bool {
    $path = storagePath($file);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return (bool)file_put_contents($path, $json);
}

?>

