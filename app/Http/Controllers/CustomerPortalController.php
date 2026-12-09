<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Customers\Models\Customer;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Website\Models\SupportTicket;
use App\Modules\Website\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function dashboard(): View
    {
        $customer = $this->resolveCustomer();

        return view('account.dashboard', [
            'customer' => $customer,
            'visaFiles' => $customer ? VisaFile::query()->with(['country', 'visaType'])->where('customer_id', $customer->id)->latest()->get() : collect(),
            'umrahTrips' => $customer ? UmrahPassenger::query()->with(['group.package', 'installments'])->where('customer_id', $customer->id)->latest()->get() : collect(),
            'tourBookings' => $customer ? TourBooking::query()->with('package')->where('customer_id', $customer->id)->latest()->get() : collect(),
            'hotelBookings' => $customer ? HotelBooking::query()->with(['hotel', 'voucher'])->where('customer_id', $customer->id)->latest()->get() : collect(),
            'invoices' => $customer ? Invoice::query()->where('customer_id', $customer->id)->latest('invoice_date')->get() : collect(),
            'receipts' => $customer ? Receipt::query()->where('customer_id', $customer->id)->latest('receipt_date')->get() : collect(),
            'documents' => $customer ? $customer->documents()->latest()->get() : collect(),
            'tickets' => $customer ? SupportTicket::query()->where('customer_id', $customer->id)->latest()->get() : collect(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update(['name' => $validated['name'], 'phone' => $validated['phone']]);

        $customer = $this->resolveCustomer();
        $customer?->update($validated);

        return back()->with('portal_success', 'Profile updated successfully.');
    }

    public function submitPaymentProof(Request $request, PaymentGatewayService $payments): RedirectResponse
    {
        $customer = $this->resolveCustomer();
        abort_if($customer === null, 403);

        $validated = $request->validate([
            'invoice_id' => ['nullable', 'integer', 'exists:invoices,id'],
            'gateway' => ['required', 'in:manual_bkash,manual_nagad,manual_bank,sslcommerz'],
            'amount' => ['required', 'numeric', 'min:1'],
            'reference_no' => ['required', 'string', 'max:100'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $proofPath = $request->hasFile('proof')
            ? $request->file('proof')?->store('payment-proofs', 'private_vault')
            : null;

        $payments->submitManualProof([
            'customer_id' => $customer->id,
            'invoice_id' => $validated['invoice_id'] ?? null,
            'gateway' => $validated['gateway'],
            'amount' => $validated['amount'],
            'reference_no' => $validated['reference_no'],
            'proof_path' => $proofPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('portal_success', 'Payment proof submitted! Our accounts team will verify and issue your Money Receipt shortly.');
    }

    public function createTicket(Request $request): RedirectResponse
    {
        $customer = $this->resolveCustomer();
        abort_if($customer === null, 403);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        SupportTicket::query()->create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        return back()->with('portal_success', 'Support ticket opened. Our Dhaka support desk will reply soon.');
    }

    public function gdprExport(): JsonResponse
    {
        $customer = $this->resolveCustomer();
        abort_if($customer === null, 404);

        return response()->json([
            'exported_at' => now()->toIso8601String(),
            'profile' => [
                'code' => $customer->customer_code,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'address' => $customer->address,
                'passport_last4' => $customer->passport_last4,
            ],
            'invoices_count' => Invoice::query()->where('customer_id', $customer->id)->count(),
            'visa_files_count' => VisaFile::query()->where('customer_id', $customer->id)->count(),
            'umrah_registrations_count' => UmrahPassenger::query()->where('customer_id', $customer->id)->count(),
        ]);
    }

    public function gdprDeleteRequest(): RedirectResponse
    {
        $customer = $this->resolveCustomer();
        abort_if($customer === null, 404);

        $customer->update(['gdpr_deletion_requested_at' => now()]);

        return back()->with('portal_success', 'Your data deletion request has been logged for compliance review (statutory financial records retained per Bangladesh tax law).');
    }

    private function resolveCustomer(): ?Customer
    {
        $user = Auth::user();
        if ($user === null) {
            return null;
        }

        return Customer::query()->where('user_id', $user->id)->first();
    }
}
