@if(isset($footerPublicPages) && $footerPublicPages->isNotEmpty())
    <div class="mt-2 flex flex-wrap justify-center items-center gap-x-4 gap-y-1 text-[11px] text-gray-400">
        @foreach($footerPublicPages as $footerPage)
            <a href="{{ route('public.page.show', $footerPage->slug) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="hover:text-white transition underline-offset-2 hover:underline">
                {{ $footerPage->titulo }}
            </a>
        @endforeach
    </div>
@endif
