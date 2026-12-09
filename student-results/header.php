<?php
// Agar page ne $title set nahi kiya, to yeh default title use hoga
$pageTitle = $title ?? "Class Results";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> | Student Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Student Results</h1>
    <p>Scores, grades and class average</p>
</header>

<main>