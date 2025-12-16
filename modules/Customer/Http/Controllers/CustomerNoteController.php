<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerNote;
use Modules\Master\Models\AuditLog;

class CustomerNoteController extends Controller
{
    public function store(Request $request, Customer $customer): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'note_type' => ['nullable', 'string', 'max:50'],
            'body' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $note = CustomerNote::query()->create([
            'tenant_id' => $tenantId,
            'customer_id' => $customer->id,
            'user_id' => $request->user()?->id,
            'note_type' => $data['note_type'] ?? null,
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
            'visibility' => 'internal',
            'is_pinned' => (bool) ($data['is_pinned'] ?? false),
        ]);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'customer_note_created',
                'Müşteri notu oluşturuldu: müşteri #' . $customer->id . ' / not #' . $note->id,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Not başarıyla eklendi.');
    }

    public function destroy(Customer $customer, CustomerNote $note): RedirectResponse
    {
        if ($note->customer_id !== $customer->id) {
            abort(404);
        }

        $noteId = $note->id;
        $note->delete();

        if (request()->user()) {
            AuditLog::record(
                request()->user()->id,
                'customer_note_deleted',
                'Müşteri notu silindi: müşteri #' . $customer->id . ' / not #' . $noteId,
                request()->ip(),
                request()->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Not silindi.');
    }
}
