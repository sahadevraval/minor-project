<?php
// =====================================================
// HEADER — Included at the top of every admin page
// =====================================================
// Contains: HTML doctype, <head> section, CSS links,
// and opens the page wrapper div.
// =====================================================

// $page_title should be set before including this file
// e.g., $page_title = "Dashboard";
if (!isset($page_title)) {
    $page_title = "TTMS Admin";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TTMS - Time Table Management System for K.D. Polytechnic, Patan">
    <title><?php echo htmlspecialchars($page_title); ?> | TTMS</title>

    <!-- Bootstrap 5 CSS (from CDN — no download needed) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (for sidebar icons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts — Inter (clean, modern font) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Our custom CSS -->
    <link href="/ttms/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Main page wrapper (sidebar + content area) -->
<div class="d-flex" id="page-wrapper">
