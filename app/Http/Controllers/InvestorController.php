<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ExamApiService;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Client\RequestException;

class InvestorController extends Controller
{
    public function index()
    {
        return view('investor.index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'contact_number' => ['nullable', 'string', 'max:50'],
        ]);

        // Example transformation: trim, title-case name, prefix contact number with + if digits only
        $payload = [
            'name' => mb_convert_case(trim($validated['name']), MB_CASE_TITLE, 'UTF-8'),
        ];

        if (isset($validated['email'])) {
            $payload['email'] = strtolower(trim($validated['email']));
        }

        if (isset($validated['contact_number'])) {
            $num = preg_replace('/\s+/', '', $validated['contact_number']);
            if (preg_match('/^\d+$/', $num)) {
                $num = '+' . $num;
            }
            $payload['contact_number'] = $num;
        }

        $service = new ExamApiService();

        try {
            $response = $service->updateInvestor($id, $payload);
            return response()->json(['message' => 'Investor updated', 'data' => $response->json()], 200);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (RequestException $e) {
            return response()->json(['message' => 'Upstream API error', 'error' => $e->getMessage()], 502);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Unexpected error', 'error' => $e->getMessage()], 500);
        }
    }
}
