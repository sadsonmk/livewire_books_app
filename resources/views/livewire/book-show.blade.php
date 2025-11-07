<div class="p-6">
    <table class="min-w-full border-collapse border border-gray-300 mb-5">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 border border-gray-300">Title</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 border border-gray-300">Author</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 border border-gray-300">Rating</th>
            </tr>
        </thead>
        <tbody>
            <tr class="odd:bg-white even:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900 border border-gray-300">{{ $book->title }}</td>
                <td class="px-6 py-4 text-sm text-gray-900 border border-gray-300">{{ $book->author }}</td>
                <td class="px-6 py-4 text-sm text-gray-900 border border-gray-300">{{ $book->rating }}</td>
            </tr>
        </tbody>
    </table>
    <a wire:navigate href="/books" class="text-blue-500 font-bold text-center mt-10 border border-gray-400 pt-2 pb-2 pl-4 pr-4"> <- Back</a>
</div>
