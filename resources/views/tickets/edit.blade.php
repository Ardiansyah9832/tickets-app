@extends('layouts.app')

@section('content')
<h2>Edit Ticket</h2>

<form action="{{ route('tickets.update',$ticket->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="title" value="{{ $ticket->title }}" class="form-control mb-2">

<textarea name="description" class="form-control mb-2">{{ $ticket->description }}</textarea>

<select name="status" class="form-control mb-2">
    <option value="open" {{ $ticket->status=='open'?'selected':'' }}>Open</option>
    <option value="process" {{ $ticket->status=='process'?'selected':'' }}>Process</option>
    <option value="closed" {{ $ticket->status=='closed'?'selected':'' }}>Closed</option>
</select>

<button class="btn btn-primary">Update</button>
</form>

@endsection
