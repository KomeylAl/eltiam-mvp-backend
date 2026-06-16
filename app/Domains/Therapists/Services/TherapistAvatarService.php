<?php

namespace App\Domains\Therapists\Services;

use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Services\AbstractService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TherapistAvatarService extends AbstractService
{
    public function store(TherapistProfile $therapist, UploadedFile $file): TherapistProfile
    {
        $disk = (string) config('eltiam.therapist.avatar_disk', 'public');
        $directory = "therapist-avatars/{$therapist->organization_id}";

        if ($therapist->avatar !== null && ! Str::startsWith($therapist->avatar, ['http://', 'https://'])) {
            Storage::disk($disk)->delete($therapist->avatar);
        }

        $path = $file->store($directory, $disk);

        $therapist->update(['avatar' => $path]);

        return $therapist->fresh(['user']);
    }
}
