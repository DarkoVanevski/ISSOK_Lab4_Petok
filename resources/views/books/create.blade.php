@extends('layout')
@section('content')
    <h1>Add Book</h1>

    <form method="POST" action="{{route('books.store')}}">
        @csrf
        <div class="form-control">
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div class="form-control">
            <label for="author">Author:</label>
            <input type="text" name="author" id="author" required>
        </div>
        <div class="form-control">
            <label for="year">Year:</label>
            <input type="number" name="year" id="year" required>
        </div>
        <div class="form-control">
            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn" id="isbn" required>
        </div>
        <div class="form-control">
            <label for="genre">Genre:</label>
            <input type="text" name="genre" id="genre" required>
        </div>
        <div class="form-control">
            <label for="borrower">Borrower:</label>
            <input type="text" name="borrower" id="borrower">
        </div>
        <div class="form-control">
            <label for="dateBorrowed">Date Borrowed:</label>
            <input type="date" name="dateBorrowed" id="dateBorrowed">
        </div>
        <div class="form-control">
            <label for="dateReturned">Date Returned:</label>
            <input type="date" name="dateReturned" id="dateReturned">
        </div>
        <button class="btn btn-primary">Add book</button>
    </form>
@endsection
