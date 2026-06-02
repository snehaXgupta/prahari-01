<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Challan;
use App\Models\Cases;
use App\Models\Prahari;
use App\Models\Category;

class ChallanController extends Controller
{
    // PAGE
    public function challans()
    {
        $cases = Cases::where('status', 'Closed')->get();
        $praharis = Prahari::all();
        $categories = Category::all();

        return view('admin.challans', compact('cases', 'praharis', 'categories'));
    }

    // DATATABLE
    public function getChallans()
    {
        $data = Challan::with(['case', 'prahari', 'category'])->select('challans.*');

        return datatables()->of($data)
            ->addIndexColumn()
            ->addColumn('prahari_uid', fn($r) => $r->prahari->prahari_uid ?? 'N/A')
            ->addColumn('prahari_name', fn($r) => $r->prahari->name ?? '')
            ->addColumn('case_uid', fn($r) => $r->case->case_uid ?? 'N/A')
            ->addColumn('case_location', fn($r) => $r->case->location ?? '')
            ->addColumn('category_type', fn($r) => $r->category->type ?? '')
            ->editColumn('date', function($r) {
                return $r->date ? \Carbon\Carbon::parse($r->date)->format('Y-m-d H:i:s') : '';
            })
            ->editColumn('fine_amount', function($r) {
                return '<span class="text-dark">₹' . number_format($r->fine_amount, 2) . '</span>';
            })
            ->addColumn('action', function($r){
                $name = addslashes($r->prahari->name ?? 'Prahari');
                return '
                    <a href="javascript:void(0);" onclick="viewPrahariActivity('.$r->prahari_id.', \''.$name.'\')" class="text-primary fs-5 mx-1" title="Prahari Activity"><i class="bi bi-info-circle"></i></a>
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$r->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                ';
            })
            ->filterColumn('prahari_name', function($query, $keyword) {
                $query->whereHas('prahari', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('prahari_uid', function($query, $keyword) {
                $query->whereHas('prahari', function($q) use ($keyword) {
                    $q->where('prahari_uid', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('case_uid', function($query, $keyword) {
                $query->whereHas('case', function($q) use ($keyword) {
                    $q->where('case_uid', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('category_type', function($query, $keyword) {
                $query->whereHas('category', function($q) use ($keyword) {
                    $q->where('type', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['action', 'fine_amount'])
            ->make(true);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required',
            'prahari_id' => 'required',
            'category_id' => 'required',
            'vehicle_number' => 'required',
            'fine_amount' => 'required',
            'date' => 'required',
            'status' => 'required'
        ]);

        Challan::create($request->all());

        return response()->json(['message' => 'Challan created successfully']);
    }

    
    // EDIT
    public function edit($id)
    {
        $challan = Challan::findOrFail($id);
        $data = $challan->toArray();
        if ($challan->date) {
            $data['date'] = \Carbon\Carbon::parse($challan->date)->format('Y-m-d\TH:i');
        }
        return response()->json($data);
    }

    // UPDATE




    public function update(Request $request, $id)
    {
        $request->validate([
            'case_id' => 'required',
            'prahari_id' => 'required',
            'category_id' => 'required',
            'vehicle_number' => 'required',
            'fine_amount' => 'required',
            'date' => 'required',
            'status' => 'required'
        ]);

        $challan = Challan::findOrFail($id);
        $challan->update($request->all());

        return response()->json(['message' => 'Challan updated successfully']);
    }

    // DELETE

    public function delete($id)
    {
        Challan::findOrFail($id)->delete();

        return response()->json(['message' => 'Challan deleted successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Paid,Cancelled'
        ]);

        $challan = Challan::findOrFail($id);
        $challan->update(['status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Challan status updated successfully'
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
            'prahari' => 'prahari_name',
            'prahari name' => 'prahari_name',
            'prahari_name' => 'prahari_name',
            'prahari id' => 'prahari_uid',
            'prahari_id' => 'prahari_uid',
            'prahari uid' => 'prahari_uid',
            'prahari_uid' => 'prahari_uid',
            'case id' => 'case_uid',
            'case_id' => 'case_uid',
            'case uid' => 'case_uid',
            'case_uid' => 'case_uid',
            'case location' => 'case_location',
            'case_location' => 'case_location',
            'category' => 'category_name',
            'category name' => 'category_name',
            'category_name' => 'category_name',
            'category_id' => 'category_id',
            'vehicle number' => 'vehicle_number',
            'vehicle_number' => 'vehicle_number',
            'fine amount' => 'fine_amount',
            'fine_amount' => 'fine_amount',
            'status' => 'status',
            'date' => 'date',
        ];

        $headers = array_map(function($header) use ($aliases) {
            $header = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}]/u', '', $header);
            $clean = strtolower(trim(str_replace('"', '', $header)));
            return $aliases[$clean] ?? $clean;
        }, $headers);

        $required = ['case_uid', 'vehicle_number', 'date'];
        $friendlyNames = [
            'case_uid' => 'Case ID',
            'vehicle_number' => 'Vehicle Number',
            'date' => 'Date',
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

            $caseUid = trim($data['case_uid']);
            $vehicleNumber = trim($data['vehicle_number']);
            $dateStr = trim($data['date']);

            if (empty($caseUid) || empty($vehicleNumber) || empty($dateStr)) {
                continue;
            }

            $case = Cases::where('case_uid', $caseUid)->first();
            if (!$case) {
                continue;
            }

            $prahari = null;
            if (isset($data['prahari_uid']) && !empty(trim($data['prahari_uid']))) {
                $prahari = Prahari::where('prahari_uid', trim($data['prahari_uid']))->first();
            }
            if (!$prahari && isset($data['prahari_mobile']) && !empty(trim($data['prahari_mobile']))) {
                $prahari = Prahari::where('mobile', trim($data['prahari_mobile']))->first();
            }

            if (!$prahari) {
                $prahari = Prahari::find($case->prahari_id);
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
                $category = Category::find($case->category_id);
            }
            if (!$category) {
                continue;
            }

            try {
                $date = \Carbon\Carbon::parse($dateStr);
            } catch (\Exception $e) {
                continue;
            }

            $existing = Challan::where('case_id', $case->id)->first();

            $fineAmountRaw = isset($data['fine_amount']) ? trim($data['fine_amount']) : '';
            $fineAmount = preg_replace('/[^\d.]/', '', $fineAmountRaw);
            if (empty($fineAmount)) {
                $fineAmount = $existing ? $existing->fine_amount : $category->amount;
            }
            $status = isset($data['status']) && !empty(trim($data['status'])) ? trim($data['status']) : ($existing ? $existing->status : 'Pending');

            $status = in_array($status, ['Paid', 'Pending', 'Cancelled']) ? $status : 'Pending';

            if ($existing) {
                if ($existing->case_id == $case->id &&
                    $existing->prahari_id == $prahari->id &&
                    $existing->category_id == $category->id &&
                    $existing->vehicle_number === $vehicleNumber &&
                    (float)$existing->fine_amount === (float)$fineAmount &&
                    $existing->status === $status &&
                    \Carbon\Carbon::parse($existing->date)->format('Y-m-d H:i:s') === $date->format('Y-m-d H:i:s')) {
                    $skipped++;
                } else {
                    $existing->update([
                        'prahari_id' => $prahari->id,
                        'category_id' => $category->id,
                        'vehicle_number' => $vehicleNumber,
                        'fine_amount' => $fineAmount,
                        'status' => $status,
                        'date' => $date
                    ]);
                    $updated++;
                }
            } else {
                Challan::create([
                    'prahari_id' => $prahari->id,
                    'case_id' => $case->id,
                    'category_id' => $category->id,
                    'vehicle_number' => $vehicleNumber,
                    'fine_amount' => $fineAmount,
                    'status' => $status,
                    'date' => $date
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