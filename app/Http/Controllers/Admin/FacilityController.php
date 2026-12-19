<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $category = $request->input('category');

        $facilities = Facility::with('rooms')
            ->withCount('rooms')

            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })

            ->when($status === 'active', function ($query) {
                $query->where('is_active', true);
            })

            ->when($status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })

            ->when($category, function ($query, $category) {
                $query->where('category', $category);
            })

            ->orderBy('category')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $totalFacilities = Facility::count();

        $activeFacilities = Facility::where('is_active', true)->count();

        $inactiveFacilities = Facility::where('is_active', false)->count();

        $propertyFacilities = Facility::where('category', 'property')->count();

        $roomAmenities = Facility::where('category', 'amenity')->count();

        $villaServices = Facility::where('category', 'service')->count();

        return view('admin.facilities.index', compact(
            'facilities',
            'totalFacilities',
            'activeFacilities',
            'inactiveFacilities',
            'propertyFacilities',
            'roomAmenities',
            'villaServices',
            'search',
            'status',
            'category'
        ));
    }

    public function create()
    {
        $rooms = Room::with('roomType')
            ->orderBy('room_name')
            ->get();

        return view('admin.facilities.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateFacility($request);

        $roomIds = $validated['room_ids'] ?? [];

        unset($validated['room_ids'], $validated['image']);

        $imagePath = $this->uploadImage($request);

        $validated['image_path'] = $imagePath;

        try {

            DB::transaction(function () use ($validated, $roomIds) {

                $facility = Facility::create($validated);

                $facility->rooms()->sync($roomIds);

            });

        } catch (\Throwable $e) {

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility added successfully.');
    }

    public function edit(Facility $facility)
    {
        $facility->load('rooms');

        $rooms = Room::with('roomType')
            ->orderBy('room_name')
            ->get();

        return view('admin.facilities.edit', compact(
            'facility',
            'rooms'
        ));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $this->validateFacility($request, $facility);

        $roomIds = $validated['room_ids'] ?? [];

        unset($validated['room_ids'], $validated['image']);

        $oldImage = $facility->image_path;

        $newImage = $this->uploadImage($request);

        if ($newImage) {
            $validated['image_path'] = $newImage;
        }

        try {

            DB::transaction(function () use (
                $facility,
                $validated,
                $roomIds
            ) {

                $facility->update($validated);

                $facility->rooms()->sync($roomIds);

            });

        } catch (\Throwable $e) {

            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility)
    {
        $imagePath = $facility->image_path;

        DB::transaction(function () use ($facility) {

            $facility->rooms()->detach();

            $facility->delete();

        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility deleted successfully.');
    }

    private function validateFacility(
        Request $request,
        ?Facility $facility = null
    ): array
    {
        $uniqueName = Rule::unique('facilities', 'name');

        if ($facility) {
            $uniqueName->ignore($facility->id);
        }

        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                $uniqueName
            ],

            'category' => [
                'required',
                Rule::in([
                    'property',
                    'amenity',
                    'service'
                ])
            ],

            'description' => 'nullable|string',

            'is_active' => 'required|boolean',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',

            'room_ids' => 'nullable|array',

            'room_ids.*' => 'required|integer|distinct|exists:rooms,id'

        ]);
    }

    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')
            ->store('facilities', 'public');

        if (!$path) {
            throw ValidationException::withMessages([
                'image' => 'Unable to upload the facility image.'
            ]);
        }

        return $path;
    }
}
