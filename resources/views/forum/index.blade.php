@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Forum Topics</h3>

    <ul>
        @foreach($topics as $topic)
            <li>
                <a href="/forum/{{ $topic->id }}">
                    {{ $topic->title }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
@endsection
