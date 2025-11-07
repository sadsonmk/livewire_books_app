<div>
    {{-- Success is as dangerous as failure. --}}
    <li class="flex justify-center gap-x-2 py-5 bg-amber-50 p-6 m-10 rounded-xl" >
        
        
        <div class="hidden shrink-0 sm:flex sm:flex-col sm:items-center">

            <h3 class="text-xl/6 font-semibold text-black">{{ $book->title }}</h3>
            <h4 class="text-xl/6 text-black">{{ $book->author }}</h4>
            <p class="mt-1 text-lg/5 text-blue-900">Rating: {{ $book->rating }}/10</p>
            <button class="bg-green-300 mt-5 p-5 w-full text-center cursor-pointer rounded-xl"
                wire:click="$parent.delete({{ $book->id }})"
                wire:confirm="Are you sure you want to delete this record?"
                >Delete</button>
        </div>
        <a wire:navigate href="/show/{{ $book->id }}"><span class="border border-blue-500 text-blue-500 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Details</span></a>
    </li>
</div>
