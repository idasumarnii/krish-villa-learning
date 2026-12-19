<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    // Display guest directory
    public function index(Request $request)
    {
        $search = $request->input('search');

        $guests = Guest::withCount('reservations')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('country', 'like', "%{$search}%");

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Guest statistics
        $totalGuests = Guest::count();

        $guestsWithReservations = Guest::has('reservations')
            ->count();

        $currentlyStaying = Guest::whereHas(
            'reservations',
            function ($query) {

                $query->where('status', 'checked_in');

            }
        )->count();

        return view('admin.guests.index', compact(
            'guests',
            'search',
            'totalGuests',
            'guestsWithReservations',
            'currentlyStaying'
        ));
    }

    // Display guest details
    public function show(Guest $guest)
    {
        $guest->load([
            'reservations' => function ($query) {

                $query->with([
                    'room.roomType',
                    'payment',
                ])->latest();

            },
        ]);

        return view('admin.guests.show', compact('guest'));
    }

    // Display edit guest form
    public function edit(Guest $guest)
    {
        return view('admin.guests.edit', compact('guest'));
    }

    // Update guest information
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'country' => 'nullable|string|max:100',
        ]);

        $guest->update($validated);

        return redirect()
            ->route('admin.guests.show', $guest)
            ->with(
                'success',
                'Guest information updated successfully.'
            );
    }
}
