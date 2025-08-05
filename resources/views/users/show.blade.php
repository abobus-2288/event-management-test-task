@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Профиль пользователя</h3>
            </div>
            <div class="card-body">
                <h5>{{ $user->first_name }} {{ $user->last_name }}</h5>
                <p>Логин: {{ $user->login }}</p>
                @if($user->birth_date)
                    <p>Дата рождения: {{ $user->birth_date->format('Y-m-d') }}</p>
                @endif
                <p>Дата регистрации: {{ $user->registered_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Созданные события</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Дата создания</th>
                                <th>Участники</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->events as $event)
                                <tr>
                                    <td>
                                        <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                                    </td>
                                    <td>{{ $event->created_at->format('Y-m-d H:i') }}</td>
                                    <td>{{ $event->participants()->count() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">События, в которых участвует</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Создатель</th>
                                <th>Дата создания</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->participatingEvents as $event)
                                <tr>
                                    <td>
                                        <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $event->creator) }}">
                                            {{ $event->creator->first_name }} {{ $event->creator->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $event->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
