<?php
$page_title = $page_title ?? 'Sistem Informasi PPDB';
$flash = function_exists('get_flash') ? get_flash() : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> - PPDB SMK Letris Pamulang</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/output.css">
</head>
<body class="bg-emerald-50/40 text-gray-800 min-h-screen flex flex-col">
