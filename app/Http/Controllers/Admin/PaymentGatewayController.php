<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    /**
     * Display listing of payment gateways.
     */
    public function index()
    {
        $gateways = PaymentGateway::orderBy('sort_order', 'asc')->get();
        return view('backend.payment_gateways.index', compact('gateways'));
    }

    /**
     * Update payment gateway settings.
     */
    public function update(Request $request, $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        $request->validate([
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'is_test_mode' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'currencies' => 'nullable|string',
            'config' => 'nullable|array',
        ]);

        $currencies = $request->currencies ? array_map('trim', explode(',', $request->currencies)) : $gateway->supported_currencies;

        // Merge config
        $currentConfig = json_decode($gateway->config ?? '{}', true) ?: [];
        $newConfig = array_merge($currentConfig, $request->input('config', []));

        $gateway->update([
            'display_name' => $request->display_name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'is_test_mode' => $request->boolean('is_test_mode'),
            'sort_order' => $request->sort_order ?? $gateway->sort_order,
            'supported_currencies' => $currencies,
            'config' => json_encode($newConfig),
        ]);

        return redirect()->back()->with('success', "Payment Gateway '{$gateway->display_name}' updated successfully.");
    }
}
