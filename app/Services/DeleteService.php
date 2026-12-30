<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DeleteService
{
    public function delete(
        Model $model,
        array $files = [],
        string $disk = 'public'
    ): bool {
        $deleted = DB::transaction(
            fn () => $model->delete()
        );

        if (! $deleted) {
            return false;
        }

        foreach (array_filter($files) as $file) {
            try {
                $success = Storage::disk($disk)->delete($file);

                if (! $success) {
                    Log::warning('Failed to delete file after model deletion.', [
                        'model' => get_class($model),
                        'model_id' => $model->getKey(),
                        'file' => $file,
                    ]);
                }
            } catch (Throwable $e) {
                Log::error('Exception while deleting file after model deletion.', [
                    'model' => get_class($model),
                    'model_id' => $model->getKey(),
                    'file' => $file,
                    'exception' => $e->getMessage(),
                ]);

                report($e);
            }
        }

        return true;
    }
}
