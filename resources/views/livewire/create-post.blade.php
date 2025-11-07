<div>
    {{-- The best athlete wants his opponent at his best. --}}
    
    <p class="text-center my-5">Enter your book</p>
    <form wire:submit="save" class="flex flex-col items-center space-y-4">
     <label class="w-full max-w-md">
         <span class="block text-left font-medium text-gray-700">Enter title:</span>
         <input 
             type="text" 
             wire:model="title" 
             class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 outline-none p-2"
         >
         <div>
            @error('title') <span class="text-red-500">{{ $message }}</span> @enderror 
        </div>
     </label>
     <label class="w-full max-w-md">
         <span class="block text-left font-medium text-gray-700">Enter author:</span>
         <input 
             type="text" 
             wire:model="author" 
             class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 outline-none p-2"
         >
         <div>
            @error('author') <span class="text-red-500">{{ $message }}</span> @enderror 
        </div>
     </label>
     <label class="w-full max-w-md">
         <span class="block text-left font-medium text-gray-700">Enter rating:</span>
         <input 
             type="number" 
             wire:model="rating" 
             class="mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 outline-none p-2"
         >
         <div>
            @error('rating') <span class="text-red-500">{{ $message }}</span> @enderror 
        </div>
     </label>
     <button 
         class="bg-blue-500 mt-5 p-3 w-1/3 text-white text-center cursor-pointer rounded-xl hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-50" 
         type="submit"
     >
         Save
     </button>
 </form>    
</div>
