<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\CreateEventRequest;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('creator')->withCount('participants')->get();
        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load(['creator', 'participants']);
        return view('events.show', compact('event'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(CreateEventRequest $request)
    {
        Event::create([
            ...$request->validated(),
            'creator_id' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()->route('events.index')->with('success', 'Событие успешно создано');
    }

    public function join(Event $event)
    {
        $user = auth()->user();

        if ($event->participants()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Вы уже участвуете в этом событии');
        }

        $event->participants()->attach($user->id);
        return back()->with('success', 'Вы успешно присоединились к событию');
    }

    public function leave(Event $event)
    {
        $user = auth()->user();

        if (!$event->participants()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Вы не являетесь участником этого события');
        }

        $event->participants()->detach($user->id);
        return back()->with('success', 'Вы успешно покинули событие');
    }

    public function destroy(Event $event)
    {
        if ($event->creator_id !== auth()->id()) {
            return back()->with('error', 'У вас нет прав для удаления этого события');
        }

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Событие успешно удалено');
    }
}
