<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bloom Media</title>
    <link rel="icon" href="https://fav.farm/🌸" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900">
    <div class="flex flex-col min-h-screen">
        <header class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-white/20" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="text-2xl font-bold bg-gradient-to-r from-pink-500 to-violet-600 bg-clip-text text-transparent">
                    Bloom Media
                </a>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-slate-600 hover:text-pink-500 transition-colors font-medium">Home</a>
                    <a href="/blog" class="text-slate-600 hover:text-pink-500 transition-colors font-medium">Blog</a>
                    <a href="/contact" class="text-slate-600 hover:text-pink-500 transition-colors font-medium">Contact</a>
                </nav>
                <a href="/contact" class="hidden md:inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white transition-all duration-200 bg-slate-900 rounded-full hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900">
                    Get Started
                </a>
                <!-- Mobile Menu Button (Placeholder) -->
                <button class="md:hidden text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </header>

        <main class="flex-grow pt-20">
            {{ $slot }}
        </main>

        <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-2xl font-bold bg-gradient-to-r from-pink-500 to-violet-600 bg-clip-text text-transparent">Bloom Media</span>
                        <p class="mt-4 text-slate-400 max-w-sm">Use this starter kit to build something incredible. Dynamic, fast, and scalable.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Links</h4>
                        <ul class="space-y-2 text-slate-400">
                            <li><a href="/" class="hover:text-white transition-colors">Home</a></li>
                            <li><a href="/blog" class="hover:text-white transition-colors">Blog</a></li>
                            <li><a href="/contact" class="hover:text-white transition-colors">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Legal</h4>
                        <ul class="space-y-2 text-slate-400">
                            <li><a href="#" class="hover:text-white transition-colors">Privacy</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Terms</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-slate-800 mt-12 pt-8 text-center text-slate-500 text-sm">
                    &copy; {{ date('Y') }} Bloom Media. All rights reserved.
                </div>
            </div>
        </footer>
        
        <x-chatbot />
    </div>
</body>
</html>
