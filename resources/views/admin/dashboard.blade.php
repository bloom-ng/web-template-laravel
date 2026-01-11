<x-admin-layout>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-slate-900/5">
            <div class="p-6">
                <div class="flex items-center gap-x-4">
                    <div class="text-sm font-medium leading-6 text-slate-500">Total Posts</div>
                </div>
                <div class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ \App\Models\Post::count() }}</div>
            </div>
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-900/5">
                <a href="" class="text-sm font-semibold leading-6 text-slate-900">View all <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-slate-900/5">
            <div class="p-6">
                <div class="flex items-center gap-x-4">
                    <div class="text-sm font-medium leading-6 text-slate-500">Contact Entries</div>
                </div>
                <div class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ \App\Models\ContactEntry::count() }}</div>
            </div>
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-900/5">
                <a href="" class="text-sm font-semibold leading-6 text-slate-900">View all <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </div>
</x-admin-layout>
