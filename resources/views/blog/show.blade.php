<x-layout>
    <div class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <div class="mb-10">
                <a href="/blog" class="text-sm font-semibold leading-6 text-slate-900 flex items-center gap-2 group mb-8">
                    <span aria-hidden="true" class="group-hover:-translate-x-1 transition-transform">←</span> Back to Blog
                </a>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>
                <div class="mt-4 flex items-center gap-x-4 text-xs">
                    <time datetime="{{ $post->published_at }}" class="text-slate-500">{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</time>
                </div>
            </div>
            
            @if($post->image)
            <div class="relative w-full mb-10">
                <img src="{{ $post->image }}" alt="" class="aspect-[16/9] w-full rounded-2xl bg-slate-100 object-cover">
            </div>
            @endif

            <div class="prose prose-slate prose-lg mx-auto">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>
    </div>
</x-layout>
