<?php

namespace App\Http\Controllers;

use App\Models\Prahari;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PrahariController extends Controller
{
    //  DATATABLE DATA
    public function praharis(Request $request)
    {
        if ($request->ajax()) {

            $praharis = Prahari::latest()->get();

            return DataTables::of($praharis)

                ->addIndexColumn()

                ->addColumn('action', function ($row) {
                    $url = route('praharis.activity_view', $row->id);
                    return '
                        <a href="'.$url.'" class="fs-5 mx-1" title="Activity History" style="color: #b794f4;">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$row->id.'" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    ';
                })

                ->rawColumns(['action'])

                ->make(true);
        }

        return view('admin.praharis');
    }

    // store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10',
            'adhaar_number' => 'required|digits:12|unique:praharis,adhaar_number',
            'bank_account_number' => 'required|unique:praharis,bank_account_number',
            'ifsc_code' => 'required|string|size:11',
            'adhaar_status' => 'required|in:Verified,Unverified',
            'status' => 'required|in:Active,Inactive',
        ]);

        // Generate a unique UID
        $uid = 'PRH' . rand(100000, 999999);
        while (Prahari::where('prahari_uid', $uid)->exists()) {
            $uid = 'PRH' . rand(100000, 999999);
        }
        $validated['prahari_uid'] = $uid;

        Prahari::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Prahari Added Successfully'
        ]);
    }

    // ediT
    public function edit($id)
    {
        $prahari = Prahari::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $prahari
        ]);
    }

    //
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10',
            'adhaar_number' => 'required|digits:12|unique:praharis,adhaar_number,'.$id,
            'bank_account_number' => 'required|unique:praharis,bank_account_number,'.$id,
            'ifsc_code' => 'required|string|size:11',
            'adhaar_status' => 'required|in:Verified,Unverified',
            'status' => 'required|in:Active,Inactive',
        ]);

        $prahari = Prahari::findOrFail($id);

        $prahari->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Prahari Updated Successfully'
        ]);
    }

    // 
    public function delete($id)
    {
        $prahari = Prahari::findOrFail($id);

        $prahari->delete();

        return response()->json([
            'status' => true,
            'message' => 'Prahari Deleted Successfully'
        ]);
    }

    public function getActivity($id)
    {
        $prahari = Prahari::with([
            'cases' => function($q) { $q->with('category')->latest(); },
            'challans' => function($q) { $q->with('category')->latest(); }
        ])->findOrFail($id);

        return response()->json([
            'status' => true,
            'prahari' => $prahari,
            'cases' => $prahari->cases,
            'challans' => $prahari->challans
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Active,Inactive'
        ]);

        $prahari = Prahari::findOrFail($id);
        $prahari->update(['status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Prahari status updated successfully'
        ]);
    }

    public function updateAdhaarStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Verified,Unverified'
        ]);

        $prahari = Prahari::findOrFail($id);
        $prahari->update(['adhaar_status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Prahari Aadhaar status updated successfully'
        ]);
    }

    public function activityView($id)
    {
        $prahari = Prahari::with([
            'cases' => function($q) { $q->with('category')->latest(); },
            'challans' => function($q) { $q->with('category')->latest(); }
        ])->findOrFail($id);

        $cases = $prahari->cases;
        $challans = $prahari->challans;

        // Total money earned (approved payments)
        $totalEarned = \App\Models\Payment::where('prahari_id', $prahari->id)
            ->where('status', 'Approved')
            ->sum('amount_paid');

        return view('admin.prahari_activity', compact('prahari', 'cases', 'challans', 'totalEarned'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return response()->json(['status' => false, 'message' => 'Failed to open file.'], 400);
        }

        // Parse header row
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return response()->json(['status' => false, 'message' => 'Empty CSV file.'], 400);
        }

        // Clean headers and map aliases
        $aliases = [
            'prahari id' => 'prahari_uid',
            'prahari_id' => 'prahari_uid',
            'prahari uid' => 'prahari_uid',
            'prahari_uid' => 'prahari_uid',
            'name' => 'name',
            'mobile' => 'mobile',
            'mobile number' => 'mobile',
            'mobile_number' => 'mobile',
            'aadhaar' => 'adhaar_number',
            'adhaar' => 'adhaar_number',
            'aadhaar number' => 'adhaar_number',
            'aadhaar_number' => 'adhaar_number',
            'adhaar number' => 'adhaar_number',
            'adhaar_number' => 'adhaar_number',
            'aadhaar status' => 'adhaar_status',
            'aadhaar_status' => 'adhaar_status',
            'adhaar status' => 'adhaar_status',
            'adhaar_status' => 'adhaar_status',
            'bank' => 'bank_account_number',
            'bank_account' => 'bank_account_number',
            'bank account' => 'bank_account_number',
            'bank account number' => 'bank_account_number',
            'bank_account_number' => 'bank_account_number',
            'ifsc' => 'ifsc_code',
            'ifsc_code' => 'ifsc_code',
            'ifcode' => 'ifsc_code',
            'ifsc code' => 'ifsc_code',
            'if_code' => 'ifsc_code',
            'status' => 'status',
        ];

        $headers = array_map(function($header) use ($aliases) {
            $header = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}]/u', '', $header);
            $clean = strtolower(trim(str_replace('"', '', $header)));
            return $aliases[$clean] ?? $clean;
        }, $headers);

        $required = ['name', 'mobile', 'bank_account_number', 'ifsc_code', 'adhaar_number'];
        $friendlyNames = [
            'name' => 'Name',
            'mobile' => 'Mobile',
            'bank_account_number' => 'Bank Account Number',
            'ifsc_code' => 'IFSC Code',
            'adhaar_number' => 'Aadhaar Number',
        ];
        foreach ($required as $req) {
            if (!in_array($req, $headers)) {
                fclose($handle);
                $friendly = $friendlyNames[$req] ?? $req;
                return response()->json([
                    'status' => false,
                    'message' => "Missing required column: '{$friendly}' in CSV headers."
                ], 400);
            }
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }
            $data = array_combine($headers, array_slice($row, 0, count($headers)));

            $name = trim($data['name']);
            $mobile = trim($data['mobile']);
            $adhaarNumber = trim($data['adhaar_number']);
            $bankAccountNumber = trim($data['bank_account_number']);
            $ifscCode = trim($data['ifsc_code']);

            if (empty($name) || empty($mobile) || empty($adhaarNumber) || empty($bankAccountNumber) || empty($ifscCode)) {
                continue;
            }

            $prahariUid = isset($data['prahari_uid']) ? trim($data['prahari_uid']) : null;

            $existing = Prahari::where('adhaar_number', $adhaarNumber)
                ->orWhere('bank_account_number', $bankAccountNumber)
                ->when($prahariUid, function($query) use ($prahariUid) {
                    $query->orWhere('prahari_uid', $prahariUid);
                })
                ->first();

            $adhaarStatus = isset($data['adhaar_status']) && !empty(trim($data['adhaar_status'])) ? trim($data['adhaar_status']) : ($existing ? $existing->adhaar_status : 'Unverified');
            $status = isset($data['status']) && !empty(trim($data['status'])) ? trim($data['status']) : ($existing ? $existing->status : 'Active');

            $adhaarStatus = in_array($adhaarStatus, ['Verified', 'Unverified']) ? $adhaarStatus : 'Unverified';
            $status = in_array($status, ['Active', 'Inactive']) ? $status : 'Active';

            if ($existing) {
                if ($existing->name === $name &&
                    $existing->mobile === $mobile &&
                    $existing->adhaar_status === $adhaarStatus &&
                    $existing->bank_account_number === $bankAccountNumber &&
                    $existing->ifsc_code === $ifscCode &&
                    $existing->adhaar_number === $adhaarNumber &&
                    $existing->status === $status) {
                    $skipped++;
                } else {
                    $existing->update([
                        'name' => $name,
                        'mobile' => $mobile,
                        'adhaar_status' => $adhaarStatus,
                        'bank_account_number' => $bankAccountNumber,
                        'ifsc_code' => $ifscCode,
                        'adhaar_number' => $adhaarNumber,
                        'status' => $status,
                    ]);
                    $updated++;
                }
            } else {
                if (empty($prahariUid)) {
                    $uid = 'PRH' . rand(100000, 999999);
                    while (Prahari::where('prahari_uid', $uid)->exists()) {
                        $uid = 'PRH' . rand(100000, 999999);
                    }
                    $prahariUid = $uid;
                }

                Prahari::create([
                    'prahari_uid' => $prahariUid,
                    'name' => $name,
                    'mobile' => $mobile,
                    'adhaar_status' => $adhaarStatus,
                    'bank_account_number' => $bankAccountNumber,
                    'ifsc_code' => $ifscCode,
                    'adhaar_number' => $adhaarNumber,
                    'status' => $status,
                ]);
                $inserted++;
            }
        }

        fclose($handle);

        return response()->json([
            'status' => true,
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped
        ]);
    }
}