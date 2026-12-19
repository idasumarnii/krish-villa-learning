<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $roomTypeId = $request->input('room_type_id');

        $rooms = Room::with(['roomType.images'])
            ->withCount('reservations')

            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {

                    $query->where('room_name', 'like', '%' . $search . '%')

                        ->orWhereHas('roomType', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });

                });
            })

            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })

            ->when($roomTypeId, function ($query, $roomTypeId) {
                $query->where('room_type_id', $roomTypeId);
            })

            ->orderBy('room_name')
            ->paginate(10)
            ->withQueryString();

        $roomTypes = RoomType::orderBy('name')->get();

        $totalRooms = Room::count();

        $activeRooms = Room::where('status', 'active')->count();

        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        $inactiveRooms = Room::where('status', 'inactive')->count();

        return view('admin.rooms.index', compact(
            'rooms',
            'roomTypes',
            'totalRooms',
            'activeRooms',
            'maintenanceRooms',
            'inactiveRooms',
            'search',
            'status',
            'roomTypeId'
        ));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRoom($request);

        Room::create($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Room added successfully.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.rooms.edit', compact(
            'room',
            'roomTypes'
        ));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $this->validateRoom($request, $room);

        $room->update($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {

            return back()->with(
                'error',
                'This room cannot be deleted because it has reservation records.'
            );
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    private function validateRoom(
        Request $request,
        ?Room $room = null
    ): array
    {
        $uniqueRoomName = Rule::unique('rooms', 'room_name');

        if ($room) {
            $uniqueRoomName->ignore($room->id);
        }

        return $request->validate([

            'room_type_id' => [
                'required',
                'integer',
                'exists:room_types,id'
            ],

            'room_name' => [
                'required',
                'string',
                'max:255',
                $uniqueRoomName
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'maintenance',
                    'inactive'
                ])
            ]

        ]);
    }
}
