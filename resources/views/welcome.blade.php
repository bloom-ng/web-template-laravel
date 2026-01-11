<x-layout>
    <!-- Hero Section -->
    <section class="relative py-20 overflow-hidden bg-slate-50 sm:py-32 lg:pb-32 xl:pb-36">
        <div class="absolute top-0 transform -translate-x-1/2 left-1/2 w-full h-full z-0 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-b from-purple-50/50 to-white/0"></div>
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-purple-200/30 blur-[100px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-pink-200/30 blur-[100px]"></div>
        </div>
        
        <div class="relative px-6 mx-auto max-w-7xl sm:px-6 lg:px-8 z-10">
            <div class="max-w-2xl mx-auto text-center">
                <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-6xl">
                    Build your next big idea with <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-violet-600">Bloom Media</span>
                </h1>
                <p class="mt-6 text-lg leading-8 text-slate-600">
                    A powerful, modern starter kit built with Laravel 11. Designed for speed, aesthetics, and developer happiness. Start shipping today.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a href="/contact" class="rounded-full bg-slate-900 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 transition-all duration-200">
                        Get Started
                    </a>
                    <a href="/blog" class="text-sm font-semibold leading-6 text-slate-900 flex items-center gap-2 group">
                        Read the Blog <span aria-hidden="true" class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>
            </div>
            
            <div class="mt-16 flow-root sm:mt-24">
                <div class="-m-2 rounded-xl bg-slate-900/5 p-2 ring-1 ring-inset ring-slate-900/10 lg:-m-4 lg:rounded-2xl lg:p-4">
                    <div class="bg-white rounded-lg shadow-xl overflow-hidden border border-slate-200 aspect-[16/9] flex items-center justify-center text-slate-300">
                        <!-- Placeholder for a dashboard image or app screenshot -->
                        <div class="text-center p-10">
                            <svg class="h-24 w-24 mx-auto text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="mt-4 block font-medium">App Screenshot Placeholder</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specs / Features -->
    <section class="py-24 bg-white sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl lg:text-center">
                <h2 class="text-base font-semibold leading-7 text-pink-600">Deploy faster</h2>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Everything you need to deploy your app</p>
                <p class="mt-6 text-lg leading-8 text-slate-600">
                    Includes a pre-configured database, authentication boilerplate, and a dynamic admin panel so you can focus on your business logic.
                </p>
            </div>
        </div>
    </section>
</x-layout>
