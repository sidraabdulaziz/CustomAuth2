@extends('layouts.app')
@section('content')

<h1 class="ms-3">Home: {{ Auth::user()->name }}</h1>

@endsection