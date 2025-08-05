@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">События</h3>
                    <div class="card-tools">
                        <a href="{{ route('events.create') }}" class="btn btn-primary">Создать событие</a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Создатель</th>
                                <th>Участники</th>
                                <th>Дата создания</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <td>
                                        <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $event->creator) }}">
                                            {{ $event->creator->first_name }} {{ $event->creator->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $event->participants_count }}</td>
                                    <td>{{ $event->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if ($event->creator_id === auth()->id())
                                            <form action="{{ route('events.destroy', $event) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                            </form>
                                        @elseif($event->participants()->where('user_id', auth()->id())->exists())
                                            <form action="{{ route('events.leave', $event) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-warning btn-sm">Отказаться от участия</button>
                                            </form>
                                        @elseif (!$event->participants()->where('user_id', auth()->id())->exists())
                                            <form action="{{ route('events.join', $event) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-success btn-sm">Принять участие</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
