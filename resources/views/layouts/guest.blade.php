<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LESKOOL') }}</title>
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            *, *::before, *::after {
                box-sizing: border-box;
            }
            body.leskool-guest-body {
                margin: 0;
                font-family: 'Figtree', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
                color: #1e293b;
                -webkit-font-smoothing: antialiased;
            }
            .leskool-guest-page {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 24px 16px;
            }
            .leskool-guest-logo {
                margin-bottom: 20px;
                text-align: center;
            }
            .leskool-guest-logo a {
                display: inline-block;
                text-decoration: none;
            }
            .leskool-guest-card {
                width: 100%;
                max-width: 440px;
                background: #ffffff;
                border-radius: 16px;
                padding: 28px 30px;
                box-shadow: 0 15px 35px rgba(4, 41, 84, 0.08);
                border: 1px solid #e2e8f0;
            }
            .leskool-guest-card label {
                display: block;
                font-size: 13.5px;
                font-weight: 600;
                color: #334155;
                margin-bottom: 6px;
            }
            .leskool-guest-card input[type="email"],
            .leskool-guest-card input[type="password"],
            .leskool-guest-card input[type="text"] {
                display: block;
                width: 100%;
                height: 44px;
                padding: 10px 14px;
                font-size: 14px;
                font-family: inherit;
                color: #0f172a;
                background-color: #ffffff;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .leskool-guest-card input:focus {
                outline: none;
                border-color: #1e40af;
                box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            }
            .leskool-guest-card button[type="submit"] {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 20px;
                font-size: 12.5px;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #ffffff;
                background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
                border: none;
                border-radius: 8px;
                cursor: pointer;
                transition: transform 0.15s ease, box-shadow 0.2s ease, opacity 0.2s ease;
                box-shadow: 0 4px 12px rgba(4, 41, 84, 0.2);
            }
            .leskool-guest-card button[type="submit"]:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 16px rgba(4, 41, 84, 0.28);
            }
            .leskool-guest-card .mt-1 { margin-top: 0.25rem; }
            .leskool-guest-card .mt-2 { margin-top: 0.5rem; }
            .leskool-guest-card .mt-4 { margin-top: 1rem; }
            .leskool-guest-card .mb-4 { margin-bottom: 1rem; }
            .leskool-guest-card .ms-4 { margin-left: 1rem; }
            .leskool-guest-card .block { display: block; }
            .leskool-guest-card .w-full { width: 100%; }
            .leskool-guest-card .flex { display: flex; }
            .leskool-guest-card .items-center { align-items: center; }
            .leskool-guest-card .justify-end { justify-content: flex-end; }
            .leskool-guest-card .justify-between { justify-content: space-between; }
            .leskool-guest-card .text-sm {
                font-size: 13.5px;
                line-height: 1.55;
            }
            .leskool-guest-card .text-gray-600 {
                color: #475569;
            }
            .leskool-guest-card .text-green-600 {
                color: #15803d;
                background: #f0fdf4;
                border: 1px solid #bbf7d0;
                border-radius: 8px;
                padding: 10px 12px;
                font-weight: 500;
            }
            .leskool-guest-card .text-red-600 {
                color: #dc2626;
                list-style: none;
                padding-left: 0;
                margin-bottom: 0;
            }
            .leskool-guest-card .underline {
                text-decoration: underline;
            }
            .leskool-guest-back {
                margin-top: 18px;
                font-size: 13.5px;
            }
            .leskool-guest-back a {
                color: #042954;
                font-weight: 600;
                text-decoration: none;
            }
            .leskool-guest-back a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased leskool-guest-body">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900 leskool-guest-page">
            <div class="leskool-guest-logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/logo-leskool.png') }}" alt="LESKOOL" style="max-height: 54px; width: auto;">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg leskool-guest-card">
                {{ $slot }}
            </div>

            <div class="leskool-guest-back">
                <a href="{{ route('login') }}">&larr; Retour à la connexion</a>
            </div>
        </div>
    </body>
</html>
