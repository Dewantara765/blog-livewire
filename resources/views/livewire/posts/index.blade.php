
<div class="p-10 container">
    <p class="font-bold text-2xl">Home</p>
    @if(session()->has('message'))
         <div class="bg-green-100 text-green-700 p-2 rounded mb-2 flex justify-between"
         x-data="{show:true }" x-show="show">
            <div>{{ session('message') }}</div>
            <div x-on:click="show = !show">x</div>
        </div>
    @endif
    <a  href="/create" wire:navigate>
    <button class="bg-blue-400 p-2 rounded-md m-2">Buat Post</button>
    </a>
    <div class="flex flex-wrap gap-3">
        @forelse($posts as $post)
        <a href="/posts/{{ $post->slug}}" wire:navigate>
            <div class="w-md overflow-hidden shadow-lg p-3 flex flex-col  justify-between">
                <div class="font-bold text-lg text-center">{{$post->title}}</div>
               @php $preview = App\Helpers\PostHelper::getPreview($post->content); @endphp
                @if($preview['firstImage']) 
                    <img src="{{ $preview['firstImage'] }}" alt="gambar 1"/>
                @endif

                {{ $preview['previewText'] }}
            </div>
        </a>
        @empty
            <div>Tidak ada post...</div>
        @endforelse
    </div>
    

   

</div>
