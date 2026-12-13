<?php
namespace App\Http\Controllers\Concerns;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
/**
 * Admin featured-image handling: upload (jpg/png/webp, max 3 MB,
 * random filename on the public disk) or external image URL,
 * with replace/remove. Admin-only via route middleware.
 */
trait HandlesThumbnailUpload {
    protected function thumbnailRules(): array {
        return [
            'thumbnail' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }
    /** Apply thumbnail input to a saved model. $directory e.g. thumbnails/guides */
    protected function applyThumbnail(Request $request, Model $model, string $directory): void {
        $changes = ['image_alt' => trim((string) $request->input('image_alt', '')) ?: null];
        if ($request->boolean('remove_image')) {
            $this->deleteUploadedThumbnail($model);
            $changes += ['image_path' => null, 'image_url' => null];
        } elseif ($request->hasFile('thumbnail')) {
            $this->deleteUploadedThumbnail($model);
            // store() generates a random filename; original name is never used.
            $changes += ['image_path' => $request->file('thumbnail')->store($directory, 'public'), 'image_url' => null];
        } elseif ($request->filled('image_url')) {
            $this->deleteUploadedThumbnail($model);
            $changes += ['image_path' => null, 'image_url' => trim((string) $request->input('image_url'))];
        } elseif ($request->exists('image_url') && trim((string) $request->input('image_url')) === '' && empty($model->image_path)) {
            $changes += ['image_url' => null];
        }
        $model->forceFill($changes)->save();
    }
    protected function deleteUploadedThumbnail(Model $model): void {
        if (! empty($model->image_path)) Storage::disk('public')->delete($model->image_path);
    }
}
