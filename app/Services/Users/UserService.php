<?php

namespace App\Services\Users;

use App\Models\User;
use App\Services\DeleteService;
use App\Traits\Upload;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

class UserService
{
    use Upload;

    public function __construct(
        protected DeleteService $deleteService
    ) {}

    public function removeAvatar(int $id): void
    {
        $user = User::findOrFail($id);

        $oldAvatar = $user->avatar;

        $user->update([
            'avatar' => null,
        ]);

        if ($oldAvatar) {
            $this->deleteFile($oldAvatar);
        }
    }

    public function save(?int $id, array $data, $avatar = null, $existingAvatar = null, ?string $uploadDir = null, bool $removeAvatar = false): ?string
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if (empty($data['mobile'])) {
            $data['mobile'] = null;
        }
        if ($removeAvatar) {
            $data['avatar'] = null;
        }
        if ($avatar instanceof UploadedFile) {
            $data['avatar'] = $this->upload($avatar, $uploadDir ?? 'users/avatars', $existingAvatar);
        }

        if ($id) {
            $user = User::findOrFail($id);
            $user->update($data);
        } else {
            $user = User::create($data);
        }

        if (! empty($data['selectedRoles'])) {
            $user->roles()->sync(collect($data['selectedRoles'])->filter()->map(fn ($id) => (int) $id)->toArray());
        }

        return $user->avatar;
    }

    public function delete(int $id): bool
    {
        $user = User::findOrFail($id);

        if ($user->id === auth('admin')->id()) {
            throw new AuthorizationException(
                'You cannot delete your own account.'
            );
        }

        return $this->deleteService->delete(
            model: $user,
            files: [$user->avatar],
            disk: 'public',
        );
    }
}
