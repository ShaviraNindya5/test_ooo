@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-bold">Dashboard</h1>
<p>Login sebagai: {{ auth()->user()->role }}</p>
@endsection