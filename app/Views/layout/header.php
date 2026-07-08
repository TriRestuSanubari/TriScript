<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TriScript - <?= $title ?? 'E-Commerce Makanan & Minuman' ?></title>
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <!-- 1. Favicon (Letakkan di sini) -->
    <!-- Ganti 'favicon.ico' dengan nama file logo kamu di folder public/ -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('img/Logo-TriScript.png') ?>">
    
    <!-- 2. Font Awesome (Wajib untuk Ikon Medsos & UI) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- 3. Tailwind & Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Neo-Brutal Custom Styles */
        .neo-border {
            border: 3px solid #000000;
        }
        
        .neo-card {
            border: 3px solid #000000;
            transition: all 0.2s ease;
            background-color: white; /* Pastikan bg putih agar shadow terlihat */
        }
        
        .neo-card:hover {
            transform: translate(-4px, -4px);
            box-shadow: 8px 8px 0px 0px #000000;
        }
        
        .neo-button {
            border: 3px solid #000000;
            transition: all 0.15s ease;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .neo-button:hover {
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px 0px #000000;
        }
        
        .neo-button:active {
            transform: translate(2px, 2px);
            box-shadow: none;
        }
        
        .neo-input {
            border: 3px solid #000000;
            transition: all 0.2s ease;
        }
        
        .neo-input:focus {
            outline: none;
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px 0px #000000;
        }
        
        .cart-item {
            border-bottom: 3px solid #000000;
            transition: all 0.2s ease;
        }
        
        .cart-item:hover {
            background-color: #f3f4f6;
            transform: translateX(4px);
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        .product-card {
            border: 3px solid #000000;
            transition: all 0.25s ease;
            background-color: white;
        }
        
        .product-card:hover {
            transform: translate(-6px, -6px);
            box-shadow: 10px 10px 0px 0px #000000;
        }

        /* Helper class tambahan untuk bayangan statis (tanpa hover) */
        .neo-shadow {
            box-shadow: 6px 6px 0px 0px #000000;
        }
    </style>
</head>
<body class="bg-[#F9FAFB]">
    <div class="min-h-screen flex flex-col">
