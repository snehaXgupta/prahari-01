<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cases;
use App\Models\Prahari;
use App\Models\Category;
use App\Models\Challan;
use Yajra\DataTables\Facades\DataTables;

class CasesController extends Controller
{
    // PAGE
    public function cases()
    {
        $praharis = Prahari::all();
        $categories = Category::all();

        return view('admin.cases', compact('praharis', 'categories'));
    }

    // dATATABLE
    public function getCases()
    {
        $data = Cases::with(['prahari', 'category'])->select('cases.*');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('prahari_name', fn($r) => $r->prahari->name ?? '')
            ->addColumn('category_type', fn($r) => $r->category->type ?? '')
            ->addColumn('vehicle_number', fn($r) => $r->vehicle_number ?? 'N/A')
            ->editColumn('violation_datetime', function($r) {
                return $r->violation_datetime ? $r->violation_datetime->format('Y-m-d H:i:s') : '';
            })
            ->editColumn('evidence_file', function($r) {
                if ($r->evidence_file && $r->evidence_file !== 'pending.jpg') {
                    $url = asset('storage/' . $r->evidence_file);
                    $vehicle = $r->vehicle_number ?? 'N/A';
                    $category = $r->category->type ?? 'N/A';
                    return '<button type="button" onclick="viewEvidence(\''.$url.'\', \''.$vehicle.'\', \''.$category.'\')" class="btn btn-sm btn-outline-primary">View Evidence</button>';
                }
                return '<span class="badge bg-primary">No File</span>';
            })
            ->addColumn('approval_status', function($r) {
                return $r->approval_status;
            })
            ->addColumn('action', function($r){
                $url = route('praharis.activity_view', $r->prahari_id);
                $buttons = '<a href="'.$url.'" class="fs-5 mx-1" title="Prahari Activity" style="color: #b794f4;"><i class="bi bi-eye"></i></a>';
                $buttons .= '<a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$r->id.'" title="Delete"><i class="bi bi-trash"></i></a>';
                
                return $buttons;
            })
            ->filterColumn('prahari_name', function($query, $keyword) {
                $query->whereHas('prahari', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('category_type', function($query, $keyword) {
                $query->whereHas('category', function($q) use ($keyword) {
                    $q->where('type', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['action', 'evidence_file', 'approval_status'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'prahari_id' => 'required',
            'category_id' => 'required',
            'vehicle_number' => 'required',
            'location' => 'required',
            'violation_datetime' => 'required',
            'evidence_file' => 'required|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:20480'
        ]);

        $data = [
            'case_uid' => 'CASE' . rand(1000, 9999),
            'prahari_id' => $request->prahari_id,
            'category_id' => $request->category_id,
            'vehicle_number' => $request->vehicle_number,
            'location' => $request->location,
            'status' => 'Open',
            'violation_datetime' => $request->violation_datetime,
            'evidence_file' => 'pending.jpg',
        ];

        if ($request->hasFile('evidence_file')) {
            $path = $request->file('evidence_file')->store('evidences', 'public');
            $data['evidence_file'] = $path;
        }

        Cases::create($data);

        return response()->json(['message' => 'Case created successfully']);
    }

   
    public function edit($id)
    {
        $case = Cases::findOrFail($id);
        return response()->json([
            'id' => $case->id,
            'prahari_id' => $case->prahari_id,
            'category_id' => $case->category_id,
            'vehicle_number' => $case->vehicle_number,
            'location' => $case->location,
            'violation_datetime' => $case->violation_datetime->format('Y-m-d\TH:i'),
            'status' => $case->status
        ]);
    }

   
    public function update(Request $request, $id)
    {
        $case = Cases::findOrFail($id);
        
        $request->validate([
            'prahari_id' => 'required',
            'category_id' => 'required',
            'location' => 'required',
            'status' => 'required',
            'violation_datetime' => 'required',
            'evidence_file' => 'nullable|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:20480'
        ]);

        $data = [
            'prahari_id' => $request->prahari_id,
            'category_id' => $request->category_id,
            'location' => $request->location,
            'status' => $request->status,
            'violation_datetime' => $request->violation_datetime,
            'evidence_file' => $case->evidence_file ?? 'pending.jpg',
        ];

        if ($request->hasFile('evidence_file')) {
            $path = $request->file('evidence_file')->store('evidences', 'public');
            $data['evidence_file'] = $path;
        }

        $case->update($data);

        return response()->json(['message' => 'Case updated successfully']);
    }

  
    public function delete($id)
    {
        Cases::findOrFail($id)->delete();

        return response()->json(['message' => 'Case deleted successfully']);
    }

    // APPROVE
    public function approve(Request $request, $id)
    {
        $case = Cases::with('category')->findOrFail($id);
        
        $vehicle_number = $request->vehicle_number ?? $case->vehicle_number;

        if (!$vehicle_number) {
            return response()->json(['message' => 'Vehicle number is required'], 422);
        }
        
        // Create the Challan automatically
        Challan::create([
            'prahari_id' => $case->prahari_id,
            'case_id' => $case->id,
            'category_id' => $case->category_id,
            'vehicle_number' => $vehicle_number,
            'fine_amount' => $case->category->amount,
            'status' => 'Pending',
            'date' => now()
        ]);

        // Mark Case 
        $case->update([
            'status' => 'Closed',
            'approval_status' => 'Approved'
        ]);

        return response()->json(['message' => 'Case Approved and Challan Generated Successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected'
        ]);

        $case = Cases::with('category')->findOrFail($id);
        $old_status = $case->approval_status;

        // If status changes to Approved, generate a Challan automatically if not already generated!
        if ($request->status === 'Approved' && $old_status !== 'Approved') {
            $exists = Challan::where('case_id', $case->id)->exists();
            if (!$exists) {
                Challan::create([
                    'prahari_id' => $case->prahari_id,
                    'case_id' => $case->id,
                    'category_id' => $case->category_id,
                    'vehicle_number' => $case->vehicle_number ?? 'UNKNOWN',
                    'fine_amount' => $case->category->amount ?? 0,
                    'status' => 'Pending',
                    'date' => now()
                ]);
            }
            $case->update([
                'status' => 'Closed',
                'approval_status' => 'Approved'
            ]);
            $msg = 'Case Approved and Challan Generated';
        } else {
            $case->update([
                'approval_status' => $request->status
            ]);
            $msg = 'Case status updated to ' . $request->status;
        }

        return response()->json([
            'status' => true,
            'message' => $msg
        ]);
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

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return response()->json(['status' => false, 'message' => 'Empty CSV file.'], 400);
        }

        // Clean headers and map aliases
        $aliases = [
            'case id' => 'case_uid',
            'case_id' => 'case_uid',
            'case uid' => 'case_uid',
            'case_uid' => 'case_uid',
            'prahari' => 'prahari_name',
            'prahari name' => 'prahari_name',
            'prahari_name' => 'prahari_name',
            'prahari id' => 'prahari_uid',
            'prahari uid' => 'prahari_uid',
            'prahari_uid' => 'prahari_uid',
            'prahari mobile' => 'prahari_mobile',
            'prahari_mobile' => 'prahari_mobile',
            'category' => 'category_name',
            'category name' => 'category_name',
            'category_name' => 'category_name',
            'category_id' => 'category_id',
            'location' => 'location',
            'vehicle number' => 'vehicle_number',
            'vehicle_number' => 'vehicle_number',
            'violation datetime' => 'violation_datetime',
            'violation_datetime' => 'violation_datetime',
            'evidence' => 'evidence_file',
            'evidence file' => 'evidence_file',
            'evidence_file' => 'evidence_file',
            'status' => 'approval_status',
            'approval status' => 'approval_status',
            'approval_status' => 'approval_status',
            'case status' => 'status',
            'case_status' => 'status',
        ];

        $headers = array_map(function($header) use ($aliases) {
            $header = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}]/u', '', $header);
            $clean = strtolower(trim(str_replace('"', '', $header)));
            return $aliases[$clean] ?? $clean;
        }, $headers);

        $required = ['location', 'violation_datetime'];
        $friendlyNames = [
            'location' => 'Location',
            'violation_datetime' => 'Violation DateTime',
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

        if (!in_array('prahari_uid', $headers) && !in_array('prahari_mobile', $headers) && !in_array('prahari_name', $headers)) {
            fclose($handle);
            return response()->json([
                'status' => false,
                'message' => "CSV must identify the Prahari using 'Prahari', 'Prahari ID', or 'Prahari Mobile'."
            ], 400);
        }

        if (!in_array('category_id', $headers) && !in_array('category_name', $headers)) {
            fclose($handle);
            return response()->json([
                'status' => false,
                'message' => "CSV must identify the Category using 'Category' or 'category_id'."
            ], 400);
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }
            $data = array_combine($headers, array_slice($row, 0, count($headers)));

            $location = trim($data['location']);
            $violationDatetimeStr = trim($data['violation_datetime']);

            if (empty($location) || empty($violationDatetimeStr)) {
                continue;
            }

            $prahari = null;
            if (isset($data['prahari_uid']) && !empty(trim($data['prahari_uid']))) {
                $prahari = Prahari::where('prahari_uid', trim($data['prahari_uid']))->first();
            }
            if (!$prahari && isset($data['prahari_mobile']) && !empty(trim($data['prahari_mobile']))) {
                $prahari = Prahari::where('mobile', trim($data['prahari_mobile']))->first();
            }
            if (!$prahari && isset($data['prahari_name']) && !empty(trim($data['prahari_name']))) {
                $prahari = Prahari::where('name', trim($data['prahari_name']))->first();
            }

            if (!$prahari) {
                continue;
            }

            $category = null;
            if (isset($data['category_id']) && !empty(trim($data['category_id']))) {
                $category = Category::find(trim($data['category_id']));
            }
            if (!$category && isset($data['category_name']) && !empty(trim($data['category_name']))) {
                $category = Category::where('type', 'like', trim($data['category_name']))->first();
            }

            if (!$category) {
                continue;
            }

            try {
                $violationDatetime = \Carbon\Carbon::parse($violationDatetimeStr);
            } catch (\Exception $e) {
                continue;
            }

            $caseUid = isset($data['case_uid']) ? trim($data['case_uid']) : null;
            $vehicleNumber = isset($data['vehicle_number']) ? trim($data['vehicle_number']) : null;
            $evidenceFile = isset($data['evidence_file']) && !empty(trim($data['evidence_file'])) ? trim($data['evidence_file']) : 'pending.jpg';

            $existing = null;
            if (!empty($caseUid)) {
                $existing = Cases::where('case_uid', $caseUid)->first();
            }
            if (!$existing) {
                $existing = Cases::where('prahari_id', $prahari->id)
                    ->where('category_id', $category->id)
                    ->where('vehicle_number', $vehicleNumber)
                    ->where('location', $location)
                    ->where('violation_datetime', $violationDatetime)
                    ->first();
            }

            $approvalStatus = isset($data['approval_status']) && !empty(trim($data['approval_status'])) ? trim($data['approval_status']) : ($existing ? $existing->approval_status : 'Pending');
            $status = isset($data['status']) && !empty(trim($data['status'])) ? trim($data['status']) : ($existing ? $existing->status : ($approvalStatus === 'Approved' ? 'Closed' : 'Open'));

            $status = in_array($status, ['Open', 'In Progress', 'Closed']) ? $status : 'Open';
            $approvalStatus = in_array($approvalStatus, ['Pending', 'Approved', 'Rejected']) ? $approvalStatus : 'Pending';

            if ($existing) {
                if ($existing->prahari_id == $prahari->id &&
                    $existing->category_id == $category->id &&
                    $existing->vehicle_number === $vehicleNumber &&
                    $existing->location === $location &&
                    $existing->evidence_file === $evidenceFile &&
                    $existing->status === $status &&
                    $existing->approval_status === $approvalStatus &&
                    $existing->violation_datetime->format('Y-m-d H:i:s') === $violationDatetime->format('Y-m-d H:i:s')) {
                    $skipped++;
                } else {
                    $existing->update([
                        'prahari_id' => $prahari->id,
                        'category_id' => $category->id,
                        'vehicle_number' => $vehicleNumber,
                        'location' => $location,
                        'evidence_file' => $evidenceFile,
                        'status' => $status,
                        'approval_status' => $approvalStatus,
                        'violation_datetime' => $violationDatetime,
                    ]);
                    $updated++;
                }
            } else {
                if (empty($caseUid)) {
                    $uid = 'CASE' . rand(1000, 9999);
                    while (Cases::where('case_uid', $uid)->exists()) {
                        $uid = 'CASE' . rand(1000, 9999);
                    }
                    $caseUid = $uid;
                }

                Cases::create([
                    'case_uid' => $caseUid,
                    'prahari_id' => $prahari->id,
                    'category_id' => $category->id,
                    'vehicle_number' => $vehicleNumber,
                    'location' => $location,
                    'evidence_file' => $evidenceFile,
                    'status' => $status,
                    'approval_status' => $approvalStatus,
                    'violation_datetime' => $violationDatetime,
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