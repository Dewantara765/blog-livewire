<div class="p-5 m-2">
    <div class="font-bold text-xl mb-4">Create Post</div>
    <form wire:submit.prevent="store" enctype="multipart/form-data" class="w-xl">

        <div class="mb-4 grid grid-cols-[1fr_2fr] gap-x-2">
            <label>Title</label>
            <input type="text" class="p-2 bg-gray-300 invalid:border-red-500 invalid:ring-red-500 invalid:ring-1"
            wire:model="title" placeholder="...masukkan judul">
            <div></div>
            @error('title')
            <span class=" text-red-500 text-md ">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4 grid grid-cols-[1fr_2fr] gap-x-2">
            <label>Slug</label>
            <input type="text" class="p-2 bg-gray-300 invalid:border-red-500 invalid:ring-red-500 invalid:ring-1"
            wire:model="slug" placeholder="...masukkan slug">
            <div></div>
            @error('slug')
            <span class=" text-red-500 text-md ">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4 grid grid-cols-[1fr_2fr] gap-x-2" wire:ignore>
            <label>Content</label>
                <textarea wire:model="content" class="h-1/2" x-data="{
                editor: null,
                init() {
                    ClassicEditor
                        .create(this.$refs.editor, {
                         ckfinder: {
                            uploadUrl: '{{ route('ckeditor.upload') }}',  // CKEditor upload endpoint
                            },
                            toolbar: ['heading', '|', 'bold', 'italic', '|', 'imageUpload', 'link', '|', 'undo', 'redo'],  // Add imageUpload to toolbar
                            },
                            
                            )
                        .then(editor => {
                            this.editor = editor;
                            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                            return new MyUploadAdapter(loader, '{{ csrf_token() }}');  // Pass token
                            };
                            editor.model.document.on('change:data', () => {
                                $wire.set('content', editor.getData());
                            });
                        })
                        .catch(error => console.error(error));
                }
            }" x-ref="editor" placeholder="Start typing..."></textarea>
            @error('content') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="p-2 rounded-lg bg-blue-300">Tambah</button>

    </form>
</div>


