<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $roomTypes = RoomType::with('images')
            ->withCount('rooms')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $totalRoomTypes = RoomType::count();
        $totalRooms = Room::count();

        return view('admin.room-types.index', compact(
            'roomTypes',
            'totalRoomTypes',
            'totalRooms',
            'search'
        ));
    }

    public function create()
    {
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateRoomType($request);

        $imagePaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$imagePaths
            ) {
                $roomType = RoomType::create($validated);

                $this->saveImages(
                    $request,
                    $roomType,
                    $imagePaths
                );
            });

        } catch (\Throwable $e) {

            Storage::disk('public')->delete($imagePaths);

            throw $e;
        }

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Room type added successfully.');
    }

    public function edit(RoomType $roomType)
    {
        $roomType->load('images');

        return view('admin.room-types.edit', compact(
            'roomType'
        ));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $this->validateRoomType(
            $request,
            $roomType
        );

        $imagePaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $roomType,
                $validated,
                &$imagePaths
            ) {

                $roomType = RoomType::whereKey($roomType->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $roomType->update($validated);

                $this->saveImages(
                    $request,
                    $roomType,
                    $imagePaths
                );
            });

        } catch (\Throwable $e) {

            Storage::disk('public')->delete($imagePaths);

            throw $e;
        }

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with(
                'error',
                'This room type cannot be deleted because it has registered room units.'
            );
        }

        $imagePaths = $roomType->images()
            ->pluck('image_path')
            ->toArray();

        $roomType->delete();

        Storage::disk('public')->delete($imagePaths);

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Room type deleted successfully.');
    }

    private function validateRoomType(
        Request $request,
        ?RoomType $roomType = null
    ): array {

        $uniqueName = Rule::unique(
            'room_types',
            'name'
        );

        if ($roomType) {
            $uniqueName->ignore($roomType->id);
        }

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                $uniqueName
            ],

            'description' => 'nullable|string',

            'price' => 'required|numeric|min:0|max:9999999999.99',

            'capacity' => 'required|integer|min:1|max:100',

            'images' => 'nullable|array|max:10',

            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',

        ]);

        unset($validated['images'], $validated['image']);

        return $validated;
    }

    private function saveImages(
        Request $request,
        RoomType $roomType,
        array &$imagePaths
    ): void {

        $files = $request->file('images', []);

        if ($request->hasFile('image')) {
            $files[] = $request->file('image');
        }

        if (empty($files)) {
            return;
        }

        $existingCount = $roomType->images()->count();

        if ($existingCount + count($files) > 10) {

            throw ValidationException::withMessages([
                'images' => 'A room type can have a maximum of 10 images.'
            ]);
        }

        $hasPrimary = $roomType->images()
            ->where('is_primary', true)
            ->exists();

        foreach ($files as $file) {

            $path = $file->store('rooms', 'public');

            if (!$path) {

                throw ValidationException::withMessages([
                    'images' => 'Unable to upload the image.'
                ]);
            }

            $imagePaths[] = $path;

            $roomType->images()->create([
                'image_path' => $path,
                'caption' => $roomType->name,
                'is_primary' => !$hasPrimary,
            ]);

            $hasPrimary = true;
        }
    }
}
