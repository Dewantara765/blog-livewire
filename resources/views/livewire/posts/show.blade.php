<div class="pt-10 ps-10 w-2xl">
   
        <div class="font-bold mb-5 text-center">{{ $post->title}}</div>
        <div x-data="{content : @js($post->content)}" class="post-content">
            <div x-html="content"></div>
        </div>
</div>
