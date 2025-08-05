@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $event->title }}</h3>
            </div>
            <div class="card-body">
                <p>{{ $event->description }}</p>
                <p>
                    Создатель:
                    <a href="{{ route('users.show', $event->creator) }}">
                        {{ $event->creator->first_name }} {{ $event->creator->last_name }}
                    </a>
                </p>
                <p>Дата создания: {{ $event->created_at->format('Y-m-d H:i') }}</p>

                @if($event->creator_id !== auth()->id())
                    @if($event->participants->contains(auth()->id()))
                        <form action="{{ route('events.leave', $event) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning">Отказаться от участия</button>
                        </form>
                    @else
                        <form action="{{ route('events.join', $event) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Принять участие</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Участники ({{ $event->participants->count() }})</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($event->participants as $participant)
                        <li class="list-group-item">
                            <a href="{{ route('users.show', $participant) }}">
                                {{ $participant->first_name }} {{ $participant->last_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
