<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <title>@yield('title', 'Assessment K3')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Header Gradient Marun */
        .gradient-bg {
            background: linear-gradient(135deg, #800020 0%, #4b0014 100%);
        }
        
        /* Shadow untuk card */
        .card-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Custom Radio */
        .radio-custom {
            appearance: none;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid #d1d5db;
            border-radius: 50%;
            cursor: pointer;
            position: relative;
        }

        .radio-custom:checked {
            background-color: #800020;
            border-color: #800020;
        }

        .radio-custom:checked::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0.5rem;
            height: 0.5rem;
            background-color: white;
            border-radius: 50%;
        }

        /* Badge/Tag */
        .badge-maroon {
            display: inline-block;
            background-color: #ffe6eb;
            color: #800020;
            text-xs;
            font-semibold;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            margin-bottom: 0.5rem;
        }

        /* Hover Card Maroon */
        .card-hover-maroon {
            border: 2px solid #800020;
            border-radius: 1rem;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .card-hover-maroon:hover {
            border-color: #990033;
            background-color: #ffe6eb;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1),0 4px 6px -2px rgba(0,0,0,0.05);
        }

        /* Button Gradient Marun */
        .btn-maroon {
            background: linear-gradient(to right, #800020, #4b0014);
            color: white;
            font-weight: bold;
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            display: inline-block;
            text-align: center;
        }

        .btn-maroon:hover {
            background: linear-gradient(to right, #990033, #5a001a);
            transform: scale(1.05);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#ffe6eb]">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="gradient-bg text-white py-6 shadow-lg">
            <div class="container mx-auto px-4">
                <h1 class="text-2xl md:text-3xl font-bold text-center">
                    Assessment K3
                </h1>
                <p class="text-center text-gray-100 mt-2 text-sm md:text-base">
                    Keselamatan dan Kesehatan Kerja
                </p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            @if(session('error'))
                <div class="bg-[#ffe6eb] border border-[#800020] text-[#800020] px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-[#ffe6eb] border border-[#800020] text-[#800020] px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-[#4b0014] text-white py-6 mt-12">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm">&copy; {{ date('Y') }} Assessment K3. All rights reserved.</p>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
