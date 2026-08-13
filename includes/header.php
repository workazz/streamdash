<?php
// includes/header.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

$pdo = Database::getConnection();

// Judul Halaman Dinamis
$site_title = isset($page_title) ? e($page_title) . ' - StreamDash' : 'StreamDash - MLBB Streamer Management';
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1D4533">
    <title><?= $site_title ?></title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://lottie.host/84c46f88-2859-455a-bb12-1ec181c303f9/HbZQx9qM4X.lottie">
    

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-bg': '#fdfcfc',      /* Warm Soft Cream Background */
                        'brand-primary': '#1D4533', /* Deep Forest Green */
                        'brand-dark': '#122C21',    /* Dark Accent Green */
                        'brand-light': '#E3EFEA',   /* Soft Mint Tint */
                        'brand-accent': '#2D6A4F',  /* Medium Green Accent */
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS Utility & Component Classes -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7EAE0;
            color: #122C21;
            -webkit-font-smoothing: antialiased;
        }

        /* Custom Scrollbar Bertema Forest Green */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F7EAE0;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(29, 69, 51, 0.3);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(29, 69, 51, 0.6);
        }

        /* Reusable Card Component */
        .card {
            background-color: #ffffff;
            border: 1px solid rgba(29, 69, 51, 0.12);
            border-radius: 1rem;
            box-shadow: 0 4px 20px -2px rgba(29, 69, 51, 0.04);
            transition: all 0.2s ease-in-out;
        }
        .card:hover {
            box-shadow: 0 8px 25px -4px rgba(29, 69, 51, 0.08);
        }

        /* Reusable Primary Button */
        .btn-primary {
            background-color: #1D4533;
            color: #ffffff;
            border-radius: 0.75rem;
            padding: 0.625rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-flex;
            items-center: center;
            justify-content: center;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 2px 8px rgba(29, 69, 51, 0.2);
        }
        .btn-primary:hover {
            background-color: #122C21;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(29, 69, 51, 0.3);
        }
        .btn-primary:active {
            transform: translateY(0);
        }

        /* Reusable Input & Select Fields */
        .input-field {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid rgba(29, 69, 51, 0.2);
            border-radius: 0.75rem;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            color: #122C21;
            outline: none;
            transition: all 0.2s ease-in-out;
        }
        .input-field:focus {
            border-color: #1D4533;
            box-shadow: 0 0 0 4px rgba(29, 69, 51, 0.1);
        }
    </style>
</head>
<body class="bg-brand-bg font-sans antialiased min-h-screen text-slate-800">
    <!-- Main Layout Wrapper -->
    <div class="min-h-screen flex flex-col md:flex-row overflow-x-hidden">