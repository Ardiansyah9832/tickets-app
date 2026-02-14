@extends('layouts.app')

@section('content')
<h2>Detail Ticket</h2>

<p><b>Judul:</b> {{ $ticket->title }}</p>
<p><b>Deskripsi:</b> {{ $ticket->description }}</p>
<p><b>Status:</b> {{ $ticket->status }}</p>

<a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
