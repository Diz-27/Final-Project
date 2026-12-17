<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php
// This allows each php page to have its own browser tab title without needing a separate header file
if (isset($pageTitle)) {
    echo htmlspecialchars($pageTitle);
} else {
    echo 'Event Planner';
}
?></title>

    <link rel="stylesheet" href="/239-Fall-2026/Final/styles.css">
</head>
<body>

    <header>
        <h1>Event Planner</h1>
    </header>