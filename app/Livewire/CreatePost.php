<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title("Create Post")]
class CreatePost extends Component
{
    #[Validate('required|min:3|max:255|string')]
    public $title;
    #[Validate('required|min:3|max:255|string')]
    public $author;

    #[Validate('integer|min:1|max:10')]
    public $rating;
   public function save() {
    $this->validate();

    Book::create([
        "title" => $this->title,
        "author" => $this->author,
        "rating"=> $this->rating,
    ]);

    $this->reset(['title','author','rating']);
    session()->flash('success','Successfully posted.');
    return $this->redirect('/books', navigate: true);
}
    public function render()
    {
        return view('livewire.create-post');
    }
}
