@extends('layout.app')
@section('title', 'Home Page')

@section('content')
<h1 class="text-center">Welcome to the Dashboard Page</h1>
{{ json_encode($data) }}
@endsection