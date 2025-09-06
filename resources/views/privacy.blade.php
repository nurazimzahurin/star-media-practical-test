@extends('layouts.app')

@section('title', $consentTitle)

@section('content')
<h2 class="font-bold">{!! $consentTitle !!}</h2>
<br/>
<hr>
<br/>
{!! $consentContent !!}
@endsection
