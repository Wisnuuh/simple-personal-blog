<x-layout>    
    <div class="grid grid-cols-2 gap-2 lg:grid-cols-4 lg:gap-4 justify-items-center m-5 lg:m-20">
        @for ($i = 0; $i < 9; $i++)
            <a href="#" class="card bg-base-200 min-h-32 w-full lg:w-full shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Judul Blog</h2>
                    <p class="text-balance line-clamp-3">A card component has a figure, a body part, and inside body there are title and actions parts A card component has a figure, a body part, and inside body there are title and actions parts</p>                    
                    <p class="text-xs font-light italic flex justify-end mt-4">00 Month 0000</p>
                </div>
            </a>
        @endfor
        {{-- @foreach ($blogs as $blog)
            <a href="#" class="card bg-base-200 min-h-32 w-full lg:w-full shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">{{ $blog->title }}</h2>
                    <p class="text-balance line-clamp-3">{{ $blog->text_content }}</p>
                    <p class="text-xs font-light italic flex justify-end mt-4">{{ $blog->created_at }}</p>
                </div>
            </a>
        @endforeach --}}
    </div>
</x-layout>