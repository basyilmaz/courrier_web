<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerFile;
use Modules\Master\Models\AuditLog;

class CustomerFileController extends Controller
{
    public function store(Request $request, Customer $customer): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'file' => ['required', 'file', 'max:5120'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $uploaded = $data['file'];
        $directory = "customer_files/{$tenantId}/{$customer->id}";
        $path = $uploaded->store($directory, 'public');

        $file = CustomerFile::query()->create([
            'tenant_id' => $tenantId,
            'customer_id' => $customer->id,
            'user_id' => $request->user()?->id,
            'original_name' => $uploaded->getClientOriginalName(),
            'stored_path' => $path,
            'mime_type' => $uploaded->getClientMimeType(),
            'size' => $uploaded->getSize(),
            'description' => $data['description'] ?? null,
        ]);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'customer_file_uploaded',
                'Müşteri dosyası yüklendi: müşteri #' . $customer->id . ' / dosya #' . $file->id . ' (' . $file->original_name . ')',
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Dosya başarıyla yüklendi.');
    }

    public function destroy(Customer $customer, CustomerFile $file): RedirectResponse
    {
        if ($file->customer_id !== $customer->id) {
            abort(404);
        }

        $fileId = $file->id;
        $originalName = $file->original_name;

        Storage::disk('public')->delete($file->stored_path);
        $file->delete();

        if (request()->user()) {
            AuditLog::record(
                request()->user()->id,
                'customer_file_deleted',
                'Müşteri dosyası silindi: müşteri #' . $customer->id . ' / dosya #' . $fileId . ' (' . $originalName . ')',
                request()->ip(),
                request()->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Dosya silindi.');
    }
}
