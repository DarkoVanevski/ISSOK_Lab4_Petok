@extends('layout')
@section('content')
    <h1>Edit Book</h1>

    <form method="POST" action="{{route('books.update', $book->id)}}">
        @csrf
        @method("PUT")
        <div class="form-control">
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" required value="{{$book->title}}">
        </div>
        <div class="form-control">
            <label for="author">Author:</label>
            <input type="text" name="author" id="author"  value="{{$book->author}}">
        </div>
        <div class="form-control">
            <label for="year">Year:</label>
            <input type="number" name="year" id="year" required value="{{$book->year}}">
        </div>
        <div class="form-control">
            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn" id="isbn" required value="{{$book->isbn}}">
        </div>
        <div class="form-control">
            <label for="genre">Genre:</label>
            <input type="text" name="genre" id="genre" required value="{{$book->genre}}">
        </div>
        <div class="form-control">
            <label for="borrower">Borrower:</label>
            <input type="text" name="borrower" id="borrower" value="{{$book->borrower ? $book->borrower : ""}}">
        </div>
        <div class="form-control">
            <label for="dateBorrowed">Date Borrowed:</label>
            <input type="date" name="dateBorrowed" id="dateBorrowed" value="{{$book->dateBorrowed ? $book->dateBorrowed : ""}}">
        </div>
        <div class="form-control">
            <label for="dateReturned">Date Returned:</label>
            <input type="date" name="dateReturned" id="dateReturned" value="{{$book->dateReturned ? $book->dateReturned : ""}}">
        </div>
        <button class="btn btn-primary">Edit Book</button>
    </form>
@endsection
