<div x-data="{ open: false }" class="p-4">
    <button @click="open = !open" class="bg-blue-500 text-white px-3 py-1 rounded">
        Toggle
    </button>

    <div x-show="open" class="mt-2 bg-gray-100 p-2 rounded">
        🎉 Alpine.js aktif!
    </div>
</div>
