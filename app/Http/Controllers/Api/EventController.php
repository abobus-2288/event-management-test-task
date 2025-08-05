<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Event\CreateEventRequest;
use App\Http\Resources\Api\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends ApiController
{
    public function index()
    {
        $events = Event::with('creator')->withCount('participants')->get();
        return $this->successResponse(EventResource::collection($events), 'Список событий успешно получен');
    }

    public function create(CreateEventRequest $request)
    {
        $event = Event::create([
            ...$request->validated(),
            'creator_id' => auth()->id(),
            'created_at' => now(),
        ]);

        return $this->successResponse(new EventResource($event), 'Событие успешно создано');
    }

    public function join(Event $event)
    {
        $user = auth()->user();

        if ($event->participants()->where('user_id', $user->id)->exists()) {
            return $this->errorResponse('Вы уже участвуете в этом событии', 400);
        }

        $event->participants()->attach($user->id);
        return $this->successResponse(new EventResource($event), 'Вы успешно присоединились к событию');
    }

    public function leave(Event $event)
    {
        $user = auth()->user();

        if (!$event->participants()->where('user_id', $user->id)->exists()) {
            return $this->errorResponse('Вы не являетесь участником этого события', 400);
        }

        $event->participants()->detach($user->id);
        return $this->successResponse(new EventResource($event), 'Вы успешно покинули событие');
    }

    public function destroy(Event $event)
    {
        if ($event->creator_id !== auth()->id()) {
            return $this->errorResponse('У вас нет прав для удаления этого события', 403);
        }

        $event->delete();
        return $this->successResponse(null, 'Событие успешно удалено');
    }
}
