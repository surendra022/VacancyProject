<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\CiErpSettings;

class PaymentGatewayController extends Controller
{
    public function updateByPaymentGateway(Request $request, $id)
    {
        $payment = CiErpSettings::where('setting_id', $id)->first();

        if (!$payment) {
            return response()->json([
                'status' => false,
                'message' => 'Id Not Found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'khalti_secret_key'        => 'required|string',
            'cips_merchant_id'         => 'required|string',
            'cips_app_id'              => 'required|string',
            'cips_app_name'            => 'required|string',
            'cips_pfx_pw'              => 'required|string',
            'cips_validation_password' => 'required|string',
            'cips_pfx_file'            => 'required|file',
            'esewa_live'               => 'required|boolean',
            'cips_live'                => 'required|boolean',
            'esewa_scd'                => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        
        $data['esewa_live'] = $request->boolean('esewa_live') ? DB::raw("b'1'") : DB::raw("b'0'");
        $data['cips_live']  = $request->boolean('cips_live')  ? DB::raw("b'1'") : DB::raw("b'0'");

        // File upload
        if ($request->hasFile('cips_pfx_file')) {
            if ($payment->cips_pfx_file && Storage::disk('public')->exists($payment->cips_pfx_file)) {
                Storage::disk('public')->delete($payment->cips_pfx_file);
            }

            $file = $request->file('cips_pfx_file');
            $name = $id.'_cips_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $data['cips_pfx_file'] = $file->storeAs('payments_docs', $name, 'public');
        }

        $payment->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Updated successfully',
            'data'    => $payment->fresh()
        ], 200);
    }
}
