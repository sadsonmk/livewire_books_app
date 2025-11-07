<div class="text-center p-10">
    <header>
        <div>
            <h2 class="font-bold text-2xl">Hello, {{ $name }}</h2>
            
        </div>
    </header>

    <div>
        <input type="text" wire:model.live.debounce.500ms="search"
        class="mt-3 block w-1/3 rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 outline-none p-2 m-auto" placeholder="search for a book title..."
        >
        <p class="mt-5">Here is a list of your book reviews...</p>
    </div>

    <div>
        <ul role="list" class="divide-y divide-white/5 bg-blue-950 p-8 m-5">
            @foreach($books as $book)
                <livewire:book-item :key="$book->id" :$book/>   
            @endforeach
        </ul>
        {{ $books->links() }}
    </div>
</div>