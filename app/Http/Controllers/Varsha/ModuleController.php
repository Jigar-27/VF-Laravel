<?php

namespace App\Http\Controllers\Varsha;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ModuleController extends Controller
{
    public function users(Request $request, string $module): View
    {
        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);

        $users = DB::table('user')
            ->where('role', (string) $moduleConfig['role'])
            ->orderBy('u_id')
            ->get();

        return view('varsha.modules.users-list', [
            'moduleKey' => $module,
            'moduleConfig' => $moduleConfig,
            'users' => $users,
            'isAdmin' => $this->isAdmin($request),
        ]);
    }

    public function deleteUser(Request $request, string $module, int $userId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $user = $this->moduleUserOrFail($userId, $moduleConfig);

        DB::transaction(function () use ($moduleConfig, $user): void {
            DB::table($moduleConfig['record_table'])->where('u_id', $user->u_id)->delete();
            DB::table('user')->where('u_id', $user->u_id)->delete();
        });

        return redirect()
            ->route('varsha.modules.users', ['module' => $module])
            ->with('status', 'User deleted successfully.');
    }

    public function updatePassword(Request $request, string $module, int $userId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $user = $this->moduleUserOrFail($userId, $moduleConfig);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:3'],
        ]);

        DB::table('user')
            ->where('u_id', $user->u_id)
            ->update(['password' => $validated['password']]);

        return redirect()
            ->route('varsha.modules.users', ['module' => $module])
            ->with('status', "Password for {$user->name} updated successfully.");
    }

    public function records(Request $request, string $module, int $userId): View
    {
        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);

        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:100'],
        ]);

        $recordsQuery = DB::table($moduleConfig['record_table'])
            ->where('u_id', $moduleUser->u_id)
            ->orderByDesc('id');

        if (! empty($filters['start_date']) && ! empty($filters['end_date'])) {
            $recordsQuery->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        } elseif (! empty($filters['start_date'])) {
            $recordsQuery->where('date', '>=', $filters['start_date']);
        } elseif (! empty($filters['end_date'])) {
            $recordsQuery->where('date', '<=', $filters['end_date']);
        }

        if (! empty($filters['status'])) {
            $recordsQuery->where('status', $filters['status']);
        }

        $records = $recordsQuery->paginate(15)->withQueryString();

        if ($moduleConfig['has_images'] ?? false) {
            $recordIds = $records->pluck('id')->toArray();
            if (! empty($recordIds)) {
                $images = DB::table('record_images')
                    ->where('module', $module)
                    ->whereIn('record_id', $recordIds)
                    ->get()
                    ->groupBy('record_id');

                foreach ($records as $record) {
                    $record->images = $images->get($record->id, collect());
                }
            } else {
                foreach ($records as $record) {
                    $record->images = collect();
                }
            }
        }

        $totalPayable = 0;
        $amountField = ($module === 'employee') ? 'salary' : 'price';

        $totalPayable = (clone $recordsQuery)
            ->where('status', '!=', 'Paid')
            ->sum($amountField);

        return view('varsha.modules.records', [
            'moduleKey' => $module,
            'moduleConfig' => $moduleConfig,
            'moduleUser' => $moduleUser,
            'records' => $records,
            'isAdmin' => $this->isAdmin($request),
            'filters' => $filters,
            'totalPayable' => $totalPayable,
        ]);
    }

    public function printRecords(Request $request, string $module, int $userId): View
    {
        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);

        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:100'],
        ]);

        $recordsQuery = DB::table($moduleConfig['record_table'])
            ->where('u_id', $moduleUser->u_id)
            ->orderByDesc('date');

        if (! empty($filters['start_date']) && ! empty($filters['end_date'])) {
            $recordsQuery->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        } elseif (! empty($filters['start_date'])) {
            $recordsQuery->where('date', '>=', $filters['start_date']);
        } elseif (! empty($filters['end_date'])) {
            $recordsQuery->where('date', '<=', $filters['end_date']);
        }

        if (! empty($filters['status'])) {
            $recordsQuery->where('status', $filters['status']);
        }

        $records = $recordsQuery->get();

        $amountField = ($module === 'employee') ? 'salary' : 'price';
        $totalPayable = (clone $recordsQuery)
            ->where('status', '!=', 'Paid')
            ->sum($amountField);

        return view('varsha.modules.print', [
            'moduleKey' => $module,
            'moduleConfig' => $moduleConfig,
            'moduleUser' => $moduleUser,
            'records' => $records,
            'filters' => $filters,
            'totalPayable' => $totalPayable,
        ]);
    }

    public function storeRecord(Request $request, string $module, int $userId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);

        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $rules = [];
        foreach ($moduleConfig['fields'] as $field) {
            // Status is auto-set to Pending on creation — skip it here
            if ($field['name'] === 'status') {
                continue;
            }
            $rules[$field['name']] = $this->rulesForFieldType($field['type']);
        }
        if ($moduleConfig['has_images'] ?? false) {
            $rules['base64_images'] = 'nullable|array';
            $rules['base64_images.*'] = 'string';
        }

        $payload = $request->validate($rules);
        $images = $payload['base64_images'] ?? [];
        unset($payload['base64_images']);

        $payload['u_id'] = $moduleUser->u_id;
        $payload['status'] = 'Pending';   // always start as Pending

        $recordId = DB::table($moduleConfig['record_table'])->insertGetId($payload);

        if (! empty($images)) {
            $imageInserts = [];
            foreach ($images as $imgData) {
                if (empty($imgData)) {
                    continue;
                }
                [$filePath, $mimeType] = $this->saveImageToStorage($imgData, $module, $recordId);
                $imageInserts[] = [
                    'module' => $module,
                    'record_id' => $recordId,
                    'file_path' => $filePath,
                    'mime_type' => $mimeType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            if (! empty($imageInserts)) {
                DB::table('record_images')->insert($imageInserts);
            }
        }

        return redirect()
            ->route('varsha.modules.records', ['module' => $module, 'userId' => $moduleUser->u_id])
            ->with('status', Str::headline($module).' record added successfully.');
    }

    public function deleteRecord(Request $request, string $module, int $userId, int $recordId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        // Delete image files from disk before removing DB rows
        if ($moduleConfig['has_images'] ?? false) {
            $paths = DB::table('record_images')
                ->where('module', $module)
                ->where('record_id', $recordId)
                ->pluck('file_path');

            foreach ($paths as $path) {
                Storage::disk('local')->delete($path);
            }

            DB::table('record_images')
                ->where('module', $module)
                ->where('record_id', $recordId)
                ->delete();
        }

        DB::table($moduleConfig['record_table'])
            ->where('id', $recordId)
            ->where('u_id', $moduleUser->u_id)
            ->delete();

        return redirect()
            ->route('varsha.modules.records', ['module' => $module, 'userId' => $moduleUser->u_id])
            ->with('status', 'Record deleted successfully.');
    }

    public function deleteImage(Request $request, string $module, int $userId, int $recordId, int $imageId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $img = DB::table('record_images')
            ->where('id', $imageId)
            ->where('module', $module)
            ->where('record_id', $recordId)
            ->first(['id', 'file_path']);

        if ($img) {
            Storage::disk('local')->delete($img->file_path);
            DB::table('record_images')->where('id', $img->id)->delete();
        }

        return redirect()
            ->route('varsha.modules.records', ['module' => $module, 'userId' => $moduleUser->u_id])
            ->with('status', 'Image deleted successfully.');
    }

    public function updateRecord(Request $request, string $module, int $userId, int $recordId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $rules = [];
        foreach ($moduleConfig['fields'] as $field) {
            $rules[$field['name']] = $this->rulesForFieldType($field['type']);
        }
        if ($moduleConfig['has_images'] ?? false) {
            $rules['base64_images'] = 'nullable|array';
            $rules['base64_images.*'] = 'string';
            $rules['replace_images'] = 'nullable|array';
            $rules['replace_images.*'] = 'string';
        }

        $payload = $request->validate($rules);

        $newImages = $payload['base64_images'] ?? [];
        $replaceImages = $payload['replace_images'] ?? [];   // keyed by existing image id
        unset($payload['base64_images'], $payload['replace_images']);

        DB::table($moduleConfig['record_table'])
            ->where('id', $recordId)
            ->where('u_id', $moduleUser->u_id)
            ->update($payload);

        // — Append new images ————————————————————————————
        if (! empty($newImages)) {
            $imageInserts = [];
            foreach ($newImages as $imgData) {
                if (empty($imgData)) {
                    continue;
                }
                [$filePath, $mimeType] = $this->saveImageToStorage($imgData, $module, $recordId);
                $imageInserts[] = [
                    'module' => $module,
                    'record_id' => $recordId,
                    'file_path' => $filePath,
                    'mime_type' => $mimeType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            if (! empty($imageInserts)) {
                DB::table('record_images')->insert($imageInserts);
            }
        }

        // — Replace existing images ——————————————————————
        foreach ($replaceImages as $imageId => $imgData) {
            if (empty($imgData)) {
                continue;
            }

            $existing = DB::table('record_images')
                ->where('id', (int) $imageId)
                ->where('module', $module)
                ->where('record_id', $recordId)
                ->first(['id', 'file_path']);

            if (! $existing) {
                continue;
            }

            // Delete old file from disk
            Storage::disk('local')->delete($existing->file_path);

            // Save new file
            [$newPath, $newMime] = $this->saveImageToStorage($imgData, $module, $recordId);

            DB::table('record_images')
                ->where('id', $existing->id)
                ->update([
                    'file_path' => $newPath,
                    'mime_type' => $newMime,
                    'updated_at' => now(),
                ]);
        }

        return redirect()
            ->route('varsha.modules.records', ['module' => $module, 'userId' => $moduleUser->u_id])
            ->with('status', 'Record updated successfully.');
    }

    public function serveImage(Request $request, string $module, int $userId, int $recordId, int $imageId): BinaryFileResponse
    {
        $this->moduleOrFail($module);

        $img = DB::table('record_images')
            ->where('id', $imageId)
            ->where('module', $module)
            ->where('record_id', $recordId)
            ->select(['file_path', 'mime_type'])
            ->first();

        abort_if(! $img, 404);

        $absolutePath = Storage::disk('local')->path($img->file_path);
        abort_if(! file_exists($absolutePath), 404);

        // BinaryFileResponse: zero PHP memory — kernel streams the file directly
        return response()->file($absolutePath, [
            'Content-Type' => $img->mime_type ?? 'image/jpeg',
            // Immutable 1-year cache — file content never changes (new upload = new row + new file)
            'Cache-Control' => 'private, max-age=31536000, immutable',
        ]);
    }

    /**
     * Decode a base64 data URI, save the raw binary to disk, return [filePath, mimeType].
     * JPEG is already compressed — no further compression applied to avoid CPU waste.
     */
    private function saveImageToStorage(string $dataUri, string $module, int $recordId): array
    {
        if (preg_match('/^data:([^;]+);base64,(.+)$/s', $dataUri, $m)) {
            $mimeType = $m[1];
            $rawBinary = base64_decode($m[2], true);
        } else {
            $mimeType = 'image/jpeg';
            $rawBinary = base64_decode($dataUri, true);
        }

        $ext = match ($mimeType) {
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $filename = Str::uuid().'.'.$ext;
        $path = "record-images/{$module}/{$recordId}/{$filename}";

        // put() writes the binary string to disk (single allocation)
        Storage::disk('local')->put($path, $rawBinary);

        // Free the binary from PHP memory immediately
        unset($rawBinary);

        return [$path, $mimeType];
    }

    private function moduleOrFail(string $module): array
    {
        $modules = config('varsha.modules', []);

        if (! isset($modules[$module])) {
            throw new ModelNotFoundException("Module [$module] not found.");
        }

        return $modules[$module];
    }

    private function moduleUserOrFail(int $userId, array $moduleConfig): object
    {
        $user = DB::table('user')
            ->where('u_id', $userId)
            ->where('role', (string) $moduleConfig['role'])
            ->first();

        if (! $user) {
            throw new ModelNotFoundException('User not found in selected module.');
        }

        return $user;
    }

    private function authorizeModule(Request $request, array $moduleConfig): void
    {
        $sessionRole = (int) $request->session()->get('varsha_role');

        if (! in_array($sessionRole, [1, 6, (int) $moduleConfig['role']], true)) {
            abort(403, 'You are not allowed to access this module.');
        }
    }

    private function isAdmin(Request $request): bool
    {
        return in_array((int) $request->session()->get('varsha_role'), [1, 6], true);
    }

    public function exportCsv(Request $request, string $module, int $userId): StreamedResponse
    {
        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $filters = $request->only(['start_date', 'end_date']);

        $recordsQuery = DB::table($moduleConfig['record_table'])
            ->where('u_id', $moduleUser->u_id)
            ->orderByDesc('id');

        if (! empty($filters['start_date']) && ! empty($filters['end_date'])) {
            $recordsQuery->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        } elseif (! empty($filters['start_date'])) {
            $recordsQuery->where('date', '>=', $filters['start_date']);
        } elseif (! empty($filters['end_date'])) {
            $recordsQuery->where('date', '<=', $filters['end_date']);
        }

        $records = $recordsQuery->get();
        $columns = $moduleConfig['table_columns'];
        $filename = Str::slug($moduleConfig['record_title'].'-'.$moduleUser->name).'.csv';

        return response()->streamDownload(function () use ($records, $columns) {
            $handle = fopen('php://output', 'w');

            // Header row
            $headers = array_column($columns, 'label');
            fputcsv($handle, $headers);

            foreach ($records as $record) {
                $row = [];
                foreach ($columns as $column) {
                    $row[] = $record->{$column['name']} ?? '';
                }
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function rulesForFieldType(string $type): array
    {
        return match ($type) {
            'number' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'select' => ['required', 'string', 'max:100'],
            default => ['required', 'string', 'max:255'],
        };
    }

    public function bulkUpdateStatus(Request $request, string $module, int $userId): RedirectResponse
    {
        abort_unless($this->isAdmin($request), 403);

        $moduleConfig = $this->moduleOrFail($module);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'from_status' => ['nullable', 'string', 'max:100'],
            'new_status' => ['required', 'string', 'max:100'],
        ]);

        $query = DB::table($moduleConfig['record_table'])->where('u_id', $moduleUser->u_id);

        if (! empty($validated['start_date']) && ! empty($validated['end_date'])) {
            $query->whereBetween('date', [$validated['start_date'], $validated['end_date']]);
        } elseif (! empty($validated['start_date'])) {
            $query->where('date', '>=', $validated['start_date']);
        } elseif (! empty($validated['end_date'])) {
            $query->where('date', '<=', $validated['end_date']);
        }

        if (! empty($validated['from_status'])) {
            $query->where('status', $validated['from_status']);
        }

        $updatedCount = $query->update(['status' => $validated['new_status']]);

        return redirect()
            ->route('varsha.modules.records', ['module' => $module, 'userId' => $userId])
            ->with('status', "Successfully updated {$updatedCount} records to {$validated['new_status']}.");
    }

    public function downloadReceipt(Request $request, string $module, int $userId, int $recordId)
    {
        $moduleConfig = $this->moduleOrFail($module);
        $this->authorizeModule($request, $moduleConfig);
        $moduleUser = $this->moduleUserOrFail($userId, $moduleConfig);

        $record = DB::table($moduleConfig['record_table'])
            ->where('id', $recordId)
            ->where('u_id', $moduleUser->u_id)
            ->first();

        abort_unless($record, 404);

        $pdf = Pdf::loadView('varsha.modules.receipt_pdf', [
            'moduleKey' => $module,
            'moduleConfig' => $moduleConfig,
            'moduleUser' => $moduleUser,
            'record' => $record,
        ]);

        return $pdf->download("Receipt_{$module}_{$recordId}.pdf");
    }
}
