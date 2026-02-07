<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Content Dashboard
            </h2>

            <span class="text-sm text-gray-500">
                Membership:
                <span class="font-medium text-gray-800">
                    {{ Auth::user()->membership_type }}
                </span>
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- INFO LIMIT --}}
            @if(Auth::user()->membership_type !== 'C')
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-600">
                    Your membership allows limited access to content.
                    Upgrade to get full access.
                </div>
            @endif

            {{-- ARTICLES --}}
            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Articles
                    </h3>
                    <span class="text-xs text-gray-500">
                        Showing {{ $articles->count() }} articles
                    </span>
                </div>

                <ul class="space-y-2 text-sm">
                    @forelse($articles as $article)
                        <li class="p-3 border border-gray-200 rounded hover:bg-gray-50 transition">
                            {{ $article->title }}
                        </li>
                    @empty
                        <li class="text-gray-400 text-sm">
                            No articles available.
                        </li>
                    @endforelse
                </ul>
            </div>

            {{-- VIDEOS --}}
            <div class="bg-white p-6 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Videos
                    </h3>
                    <span class="text-xs text-gray-500">
                        Showing {{ $videos->count() }} videos
                    </span>
                </div>

                <ul class="space-y-2 text-sm">
                    @forelse($videos as $video)
                        <li class="p-3 border border-gray-200 rounded hover:bg-gray-50 transition">
                            {{ $video->title }}
                        </li>
                    @empty
                        <li class="text-gray-400 text-sm">
                            No videos available.
                        </li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
