<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;
use Livewire\Attributes\Title;

class BookList extends Component
{
    
    public $name = "Sadson";
    public $search = '';
    
   public function delete(Book $book) {
    $book->delete();
   }


   #[Title('All Books')]
    public function render()
    {
        if ($this->search) {
            return view('livewire.book-list')-> with(
                [
                    'books' => Book::where('title', 'LIKE', "%{$this->search}%")->paginate(5),
                ]
            );
        }
        return view('livewire.book-list')->with([
            'books' => Book::latest()->paginate(5)
        ]);
    }
}
