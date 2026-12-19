<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillaImage;
use App\Models\VillaProfile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VillaProfileController extends Controller
{
    public function index()
    {
        $profile = VillaProfile::first();

        // Villa Cover Image
        $coverImage = $profile
            ? $profile->images()
                ->where('is_primary', true)
                ->first()
            : null;

        // Available Villa Photos
        $galleryImages = $profile
            ? $profile->images()
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->get()
            : collect();

        // Selected About Us Image
        $aboutImage = $profile?->aboutImage;

        return view('admin.villa-profile.index', compact(
            'profile',
            'coverImage',
            'galleryImages',
            'aboutImage'
        ));
    }

    public function update(Request $request)
    {
        $currentProfile = VillaProfile::first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',

            // Google Maps Information
            'maps_url' => 'nullable|url|max:2048',

            'maps_embed_url' => [
                'nullable',
                'string',
                'url:https',
                'max:4096',
                'regex:/^https:\/\/www\.google\.com\/maps\/embed\?pb=.+$/',
            ],

            // Villa Policies
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',

            // Bank Account Information
            'bank_name' => 'nullable|required_with:bank_account_name,bank_account_number|string|max:100',

            'bank_account_name' => 'nullable|required_with:bank_name,bank_account_number|string|max:150',

            'bank_account_number' => 'nullable|required_with:bank_name,bank_account_name|string|max:50',

            // Villa Cover Image
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // Villa Photos
            'villa_images' => 'nullable|array|max:10',
            'villa_images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',
            'villa_image_caption' => 'nullable|string|max:255',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',

            // About Us Information
            'about_title' => 'nullable|string|max:255',

            'about_description' => 'nullable|string',

            'about_image_id' => [
                'nullable',
                'integer',
                Rule::exists('villa_images', 'id')
                    ->where(function ($query) use ($currentProfile) {
                        $query->where(
                            'villa_profile_id',
                            $currentProfile?->id ?? 0
                        );
                    }),
            ],

        ], [
            'maps_embed_url.regex' => 'Please enter a valid Google Maps Embed URL.',

            'about_image_id.exists' => 'Please select a valid photo from Villa Photos.',
        ]);

        $captions = $validated['captions'] ?? [];
        $newPhotoCaption = $validated['villa_image_caption'] ?? null;

        unset(
            $validated['cover_image'],
            $validated['villa_images'],
            $validated['villa_image_caption'],
            $validated['captions']
        );

        $uploadedPaths = [];
        $skippedDuplicates = 0;

        try {

            DB::transaction(function () use (
                $request,
                $validated,
                $captions,
                $newPhotoCaption,
                &$uploadedPaths,
                &$skippedDuplicates
            ) {
                $profile = VillaProfile::first()
                    ?? new VillaProfile();

                $profile->fill($validated);
                $profile->save();

                $profile = VillaProfile::whereKey($profile->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Update Existing Captions
                if (!empty($captions)) {
                    $existingImages = $profile->images()->get();

                    foreach ($existingImages as $existingImage) {
                        if (array_key_exists($existingImage->id, $captions)) {
                            $captionValue = trim((string) ($captions[$existingImage->id] ?? ''));
                            $existingImage->update([
                                'caption' => $captionValue !== '' ? $captionValue : null,
                            ]);
                        }
                    }
                }

                // Index Existing Villa Image Hashes to Prevent Duplicate Uploads
                $existingHashes = $this->indexExistingImageHashes($profile);

                // Handle Cover Image Upload (or Reuse Existing Matching Image)
                if ($request->hasFile('cover_image')) {
                    $coverFile = $request->file('cover_image');
                    $coverHash = $this->hashUploadedFile($coverFile);

                    $profile->images()->update([
                        'is_primary' => false,
                    ]);

                    if ($coverHash && isset($existingHashes[$coverHash])) {
                        $existingHashes[$coverHash]->update([
                            'is_primary' => true,
                        ]);
                    } else {
                        $coverPath = $coverFile->store('villa', 'public');

                        if (!$coverPath) {
                            throw new \RuntimeException(
                                'Failed to upload cover image.'
                            );
                        }

                        $uploadedPaths[] = $coverPath;

                        $createdCover = $profile->images()->create([
                            'image_path' => $coverPath,
                            'caption' => 'Krish Villa Cover',
                            'is_primary' => true,
                        ]);

                        if ($coverHash) {
                            $existingHashes[$coverHash] = $createdCover;
                        }
                    }
                }

                // Handle Additional Villa Photos Upload (Skip Duplicates)
                if ($request->hasFile('villa_images')) {
                    $hasPrimary = $profile->images()
                        ->where('is_primary', true)
                        ->exists();

                    $trimmedCaption = trim((string) ($newPhotoCaption ?? ''));
                    $captionToSave = $trimmedCaption !== '' ? $trimmedCaption : null;

                    foreach ($request->file('villa_images') as $file) {
                        $fileHash = $this->hashUploadedFile($file);

                        if ($fileHash && isset($existingHashes[$fileHash])) {
                            $skippedDuplicates++;
                            continue;
                        }

                        $path = $file->store('villa', 'public');

                        if (!$path) {
                            throw new \RuntimeException(
                                'Failed to upload villa photo.'
                            );
                        }

                        $uploadedPaths[] = $path;

                        $createdImage = $profile->images()->create([
                            'image_path' => $path,
                            'caption' => $captionToSave,
                            'is_primary' => !$hasPrimary,
                        ]);

                        $hasPrimary = true;

                        if ($fileHash) {
                            $existingHashes[$fileHash] = $createdImage;
                        }
                    }
                }
            });

        } catch (\Throwable $e) {

            if (!empty($uploadedPaths)) {
                Storage::disk('public')->delete($uploadedPaths);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'profile' => 'Unable to update villa profile. Please try again.',
                ]);
        }

        $message = 'Villa profile updated successfully.';

        if ($skippedDuplicates > 0) {
            $message .= ' Duplicate photos already in Villa Photos were skipped.';
        }

        return redirect()
            ->route('admin.villa-profile.index')
            ->with('success', $message);
    }

    public function setPrimaryPhoto(VillaImage $villaImage)
    {
        DB::transaction(function () use ($villaImage) {
            $profile = VillaProfile::whereKey($villaImage->villa_profile_id)
                ->lockForUpdate()
                ->firstOrFail();

            $image = $profile->images()
                ->whereKey($villaImage->id)
                ->firstOrFail();

            $profile->images()->update([
                'is_primary' => false,
            ]);

            $image->update([
                'is_primary' => true,
            ]);
        });

        return redirect()
            ->route('admin.villa-profile.index')
            ->with('success', 'Primary villa photo updated successfully.');
    }

    public function destroyPhoto(VillaImage $villaImage)
    {
        $imagePath = DB::transaction(function () use ($villaImage) {
            $profile = VillaProfile::whereKey($villaImage->villa_profile_id)
                ->lockForUpdate()
                ->firstOrFail();

            $image = $profile->images()
                ->whereKey($villaImage->id)
                ->firstOrFail();

            if ((int) $profile->about_image_id === (int) $image->id) {
                $profile->update([
                    'about_image_id' => null,
                ]);
            }

            $imagePath = $image->image_path;
            $wasPrimary = $image->is_primary;

            $image->delete();

            if ($wasPrimary) {
                $nextImage = $profile->images()
                    ->oldest('id')
                    ->first();

                if ($nextImage) {
                    $nextImage->update([
                        'is_primary' => true,
                    ]);
                }
            }

            return $imagePath;
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.villa-profile.index')
            ->with('success', 'Villa photo deleted successfully.');
    }

    /**
     * Build a map of SHA-256 content hashes to existing VillaImage records.
     *
     * @return array<string, VillaImage>
     */
    private function indexExistingImageHashes(VillaProfile $profile): array
    {
        $hashes = [];
        $disk = Storage::disk('public');

        foreach ($profile->images()->get() as $image) {
            if (!$image->image_path || !$disk->exists($image->image_path)) {
                continue;
            }

            $fullPath = $disk->path($image->image_path);
            $hash = @hash_file('sha256', $fullPath);

            if ($hash) {
                $hashes[$hash] = $image;
            }
        }

        return $hashes;
    }

    private function hashUploadedFile(UploadedFile $file): ?string
    {
        $realPath = $file->getRealPath();

        if (!$realPath || !is_file($realPath)) {
            return null;
        }

        $hash = @hash_file('sha256', $realPath);

        return $hash ?: null;
    }
}
