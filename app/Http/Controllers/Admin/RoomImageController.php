<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\RoomImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoomImageController extends Controller
{
    public function setPrimary(RoomType $roomType, RoomImage $roomImage)
    {
        abort_unless(
            $roomImage->room_type_id == $roomType->id,
            404
        );

        DB::transaction(function () use ($roomType, $roomImage) {

            $roomType = RoomType::whereKey($roomType->id)
                ->lockForUpdate()
                ->firstOrFail();

            $image = $roomType->images()
                ->findOrFail($roomImage->id);

            $roomType->images()->update([
                'is_primary' => false
            ]);

            $image->update([
                'is_primary' => true
            ]);
        });

        return redirect()
            ->route('admin.room-types.edit', $roomType)
            ->with('success', 'Primary image updated successfully.');
    }

    public function destroy(RoomType $roomType, RoomImage $roomImage)
    {
        abort_unless(
            $roomImage->room_type_id == $roomType->id,
            404
        );

        $imagePath = DB::transaction(function () use (
            $roomType,
            $roomImage
        ) {

            $roomType = RoomType::whereKey($roomType->id)
                ->lockForUpdate()
                ->firstOrFail();

            $image = $roomType->images()
                ->findOrFail($roomImage->id);

            $wasPrimary = $image->is_primary;
            $path = $image->image_path;

            $image->delete();

            if ($wasPrimary) {

                $nextImage = $roomType->images()
                    ->orderBy('id')
                    ->first();

                if ($nextImage) {
                    $nextImage->update([
                        'is_primary' => true
                    ]);
                }
            }

            return $path;
        });

        Storage::disk('public')->delete($imagePath);

        return redirect()
            ->route('admin.room-types.edit', $roomType)
            ->with('success', 'Image deleted successfully.');
    }
}
