@extends('layout')
@section('content')
<h1>List books</h1>
    <a href="{{route('books.create')}}" class="btn btn-primary">Add book</a>

    <table class="table table-bordered mt-5">
        <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>ISBN</th>
            <th>Genre</th>
            <th>Borrower</th>
            <th>Date Borrowed</th>
            <th>Date Return</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{$book->title}}</td>
                    <td>{{$book->author}}</td>
                    <td>{{$book->year}}</td>
                    <td>{{$book->isbn}}</td>
                    <td>{{$book->genre}}</td>
                    <td>{{$book->borrower ?? '-'}}</td>
                    <td>{{$book->dateBorrowed ?? '-'}}</td>
                    <td>{{$book->dateReturned ?? '-'}}</td>
                    <td>
                        <a href="{{route('books.edit',$book)}}" class="btn btn-success">Edit</a>
                        <form action="{{route('books.destroy',$book)}}" method="post" style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
