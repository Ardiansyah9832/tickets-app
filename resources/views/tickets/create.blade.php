@extends('layouts.app')

@section('content')
<h2>Buat Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">
@csrf

<input type="text" name="title" class="form-control mb-2" placeholder="Judul">

<textarea name="description" class="form-control mb-2" placeholder="Deskripsi"></textarea>

<select name="status" class="form-control mb-2">
    <option value="open">Open</option>
    <option value="process">Process</option>
    <option value="closed">Closed</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>
@endsection
