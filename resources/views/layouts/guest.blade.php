<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CalMathics') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .calmathics-calculator {
            width: 70px;
            height: 85px;
            background: #4567b7;
            border-radius: 10px;
            padding: 8px;
            box-sizing: border-box;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        .calculator-screen {
            height: 22px;
            background: #d4af37;
            border-radius: 4px;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }

        .calculator-buttons {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 4px;
        }

        .calculator-button {
            height: 10px;
            background: white;
            border-radius: 2px;
        }
    </style>
    @include('components.mobile-styles')
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">

        <div>
            <a href="/" wire:navigate>
                <div class="calmathics-calculator">

                    <div class="calculator-screen">
                        CalMaths
                    </div>

                    <div class="calculator-buttons">
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                        <span class="calculator-button"></span>
                    </div>

                </div>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>

    </div>

    @include('components.cookie-consent')
</body>
</html>