<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Withdrawal;
// use App\Models\Prahari;

class PaymentController extends Controller
{
    
    public function payment()
    {
        $praharis = \App\Models\Prahari::all();
        return view('admin.payments', compact('praharis'));
    }

    // DATATABLE
    public function getPayments()
    {
        $data = Payment::with('prahari')->select('payments.*');

        return datatables()->of($data)
            ->addIndexColumn()

            ->addColumn('prahari_name', function($row){
                return $row->prahari->name ?? '';
            })

            ->addColumn('bank_account', function($row){
                $bank = $row->prahari->bank_account_number ?? 'N/A';
                $ifsc = $row->prahari->ifsc_code ?? '';
                return $ifsc ? "$bank (IFSC: $ifsc)" : $bank;
            })

            ->editColumn('date', function($r) {
                return $r->date ? \Carbon\Carbon::parse($r->date)->format('Y-m-d H:i:s') : '';
            })

            ->addColumn('action', function($row){
                return '
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function getTransactions()
    {
        $payments = Payment::with('prahari')->get()->map(function($item) {
            $bank = $item->prahari->bank_account_number ?? 'N/A';
            $ifsc = $item->prahari->ifsc_code ?? '';
            return (object)[
                'id' => $item->id,
                'type' => 'Payment',
                'prahari_name' => $item->prahari->name ?? '',
                'bank_account' => $ifsc ? "$bank (IFSC: $ifsc)" : $bank,
                'amount' => (float)$item->amount_paid,
                'status' => $item->status,
                'date' => $item->date ? \Carbon\Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $withdrawals = Withdrawal::with('prahari')->get()->map(function($item) {
            $bank = $item->bank_account ?? ($item->prahari->bank_account_number ?? 'N/A');
            $ifsc = $item->prahari->ifsc_code ?? '';
            return (object)[
                'id' => $item->id,
                'type' => 'Withdrawal',
                'prahari_name' => $item->prahari->name ?? '',
                'bank_account' => $ifsc ? "$bank (IFSC: $ifsc)" : $bank,
                'amount' => (float)$item->amount,
                'status' => $item->status,
                'date' => $item->date ? \Carbon\Carbon::parse($item->date)->format('Y-m-d H:i:s') : $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $transactions = $payments->concat($withdrawals)->sortByDesc('date')->values();

        return datatables()->of($transactions)
            ->addIndexColumn()
            ->editColumn('type', function($row) {
                return $row->type;
            })
            ->editColumn('amount', function($row) {
                if ($row->type === 'Payment') {
                    return '<span class="text-success fw-bold">+₹' . number_format($row->amount, 2) . '</span>';
                } else {
                    return '<span class="text-danger fw-bold">-₹' . number_format($row->amount, 2) . '</span>';
                }
            })
            ->addColumn('action', function($row) {
                if ($row->type === 'Payment') {
                    return '
                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                    ';
                } else {
                    return '
                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editWBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteWBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                    ';
                }
            })
            ->rawColumns(['amount', 'action'])
            ->make(true);
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'prahari_id' => 'required',
            'amount_paid' => 'required',
            'status' => 'required',
            'date' => 'required'
        ]);

        Payment::create($request->all());

        return response()->json(['message' => 'Payment created successfully']);
    }

 
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $data = $payment->toArray();
        if ($payment->date) {
            $data['date'] = \Carbon\Carbon::parse($payment->date)->format('Y-m-d\TH:i');
        }
        return response()->json($data);
    }

    
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update($request->all());

        return response()->json(['message' => 'Payment updated successfully']);
    }

   
    public function delete($id)
    {
        Payment::findOrFail($id)->delete();

        return response()->json(['message' => 'Payment deleted successfully']);
    }

    
    // WITHDRAWALS
    
    public function getWithdrawals()
    {
        $data = \App\Models\Withdrawal::with('prahari')->select('withdrawals.*');

        return datatables()->of($data)
            ->addColumn('prahari_name', function($row){
                return $row->prahari->name ?? '';
            })
            ->editColumn('bank_account', function($row){
                $bank = $row->bank_account;
                $ifsc = $row->prahari->ifsc_code ?? '';
                return $ifsc ? "$bank (IFSC: $ifsc)" : $bank;
            })
            ->editColumn('date', function($r) {
                return $r->date ? \Carbon\Carbon::parse($r->date)->format('Y-m-d H:i:s') : '';
            })
            ->addColumn('action', function($row){
                return '
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editWBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteWBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeWithdrawal(Request $request)
    {
        $request->validate([
            'prahari_id' => 'required',
            'amount' => 'required|numeric',
            'bank_account' => 'required',
            'status' => 'required',
            'date' => 'required'
        ]);

        $data = $request->all();
        
        $data['request_id'] = 'WD' . rand(1000, 9999);

        \App\Models\Withdrawal::create($data);

        return response()->json(['message' => 'Withdrawal Request created successfully']);
    }

    public function editWithdrawal($id)
    {
        $withdrawal = \App\Models\Withdrawal::findOrFail($id);
        $data = $withdrawal->toArray();
        if ($withdrawal->date) {
            $data['date'] = \Carbon\Carbon::parse($withdrawal->date)->format('Y-m-d\TH:i');
        }
        return response()->json($data);
    }

    public function updateWithdrawal(Request $request, $id)
    {
        $request->validate([
            'prahari_id' => 'required',
            'amount' => 'required|numeric',
            'bank_account' => 'required',
            'status' => 'required',
            'date' => 'required'
        ]);

        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update($request->all());

        return response()->json(['message' => 'Withdrawal updated successfully']);
    }

    public function deleteWithdrawal($id)
    {
        \App\Models\Withdrawal::findOrFail($id)->delete();

        return response()->json(['message' => 'Withdrawal deleted successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Cancelled'
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update(['status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Payment status updated successfully'
        ]);
    }

    public function updateWithdrawalStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected'
        ]);

        $withdrawal = \App\Models\Withdrawal::findOrFail($id);
        $withdrawal->update(['status' => $request->status]);

        return response()->json([
            'status' => true,
            'message' => 'Withdrawal status updated successfully'
        ]);
    }

    /**
     * Read a CSV upload into [headers, rows], mapping header aliases.
     * Returns a JsonResponse on failure, otherwise an array.
     */
    private function readCsv(Request $request, array $aliases, array $required)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (!$handle) {
            return response()->json(['status' => false, 'message' => 'Failed to open file.'], 400);
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return response()->json(['status' => false, 'message' => 'Empty CSV file.'], 400);
        }

        $headers = array_map(function ($header) use ($aliases) {
            $header = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}]/u', '', $header);
            $clean = strtolower(trim(str_replace('"', '', $header)));
            return $aliases[$clean] ?? $clean;
        }, $headers);

        foreach ($required as $req) {
            if (!in_array($req, $headers)) {
                fclose($handle);
                return response()->json([
                    'status' => false,
                    'message' => "Missing required column: '" . $req . "' in CSV headers."
                ], 400);
            }
        }

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }
            $rows[] = array_combine($headers, array_slice($row, 0, count($headers)));
        }
        fclose($handle);

        return ['headers' => $headers, 'rows' => $rows];
    }

    /** Resolve a Prahari from a CSV row by uid, mobile, or name. */
    private function resolvePrahari(array $data)
    {
        if (!empty(trim($data['prahari_uid'] ?? ''))) {
            $p = \App\Models\Prahari::where('prahari_uid', trim($data['prahari_uid']))->first();
            if ($p) return $p;
        }
        if (!empty(trim($data['prahari_mobile'] ?? ''))) {
            $p = \App\Models\Prahari::where('mobile', trim($data['prahari_mobile']))->first();
            if ($p) return $p;
        }
        if (!empty(trim($data['prahari_name'] ?? ''))) {
            return \App\Models\Prahari::where('name', trim($data['prahari_name']))->first();
        }
        return null;
    }

    // IMPORT PAYMENTS
    public function import(Request $request)
    {
        $aliases = [
            'prahari' => 'prahari_name', 'prahari name' => 'prahari_name', 'prahari_name' => 'prahari_name',
            'prahari id' => 'prahari_uid', 'prahari uid' => 'prahari_uid', 'prahari_uid' => 'prahari_uid',
            'prahari mobile' => 'prahari_mobile', 'prahari_mobile' => 'prahari_mobile',
            'amount' => 'amount_paid', 'amount paid' => 'amount_paid', 'amount_paid' => 'amount_paid',
            'status' => 'status', 'date' => 'date', 'payment date' => 'date',
        ];

        $parsed = $this->readCsv($request, $aliases, ['amount_paid']);
        if ($parsed instanceof \Illuminate\Http\JsonResponse) {
            return $parsed;
        }

        $inserted = 0;
        $skipped = 0;
        foreach ($parsed['rows'] as $data) {
            $amount = trim($data['amount_paid'] ?? '');
            $prahari = $this->resolvePrahari($data);

            if (!$prahari || $amount === '' || !is_numeric($amount)) {
                $skipped++;
                continue;
            }

            $status = trim($data['status'] ?? 'Pending');
            $status = in_array($status, ['Pending', 'Approved', 'Cancelled']) ? $status : 'Pending';

            $date = null;
            if (!empty(trim($data['date'] ?? ''))) {
                try { $date = \Carbon\Carbon::parse(trim($data['date'])); } catch (\Exception $e) { $date = null; }
            }

            Payment::create([
                'prahari_id' => $prahari->id,
                'amount_paid' => $amount,
                'status' => $status,
                'date' => $date ?? now(),
            ]);
            $inserted++;
        }

        return response()->json(['status' => true, 'inserted' => $inserted, 'updated' => 0, 'skipped' => $skipped]);
    }

    // IMPORT WITHDRAWALS
    public function importWithdrawal(Request $request)
    {
        $aliases = [
            'request id' => 'request_id', 'request_id' => 'request_id', 'request uid' => 'request_id',
            'prahari' => 'prahari_name', 'prahari name' => 'prahari_name', 'prahari_name' => 'prahari_name',
            'prahari id' => 'prahari_uid', 'prahari uid' => 'prahari_uid', 'prahari_uid' => 'prahari_uid',
            'prahari mobile' => 'prahari_mobile', 'prahari_mobile' => 'prahari_mobile',
            'amount' => 'amount',
            'bank account' => 'bank_account', 'bank_account' => 'bank_account', 'account' => 'bank_account',
            'status' => 'status', 'date' => 'date',
        ];

        $parsed = $this->readCsv($request, $aliases, ['amount']);
        if ($parsed instanceof \Illuminate\Http\JsonResponse) {
            return $parsed;
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        foreach ($parsed['rows'] as $data) {
            $amount = trim($data['amount'] ?? '');
            $prahari = $this->resolvePrahari($data);

            if (!$prahari || $amount === '' || !is_numeric($amount)) {
                $skipped++;
                continue;
            }

            $status = trim($data['status'] ?? 'Pending');
            $status = in_array($status, ['Pending', 'Approved', 'Rejected']) ? $status : 'Pending';

            $bank = trim($data['bank_account'] ?? '') ?: ($prahari->bank_account_number ?? 'N/A');

            $date = null;
            if (!empty(trim($data['date'] ?? ''))) {
                try { $date = \Carbon\Carbon::parse(trim($data['date'])); } catch (\Exception $e) { $date = null; }
            }

            $requestId = trim($data['request_id'] ?? '');
            $payload = [
                'prahari_id' => $prahari->id,
                'amount' => $amount,
                'bank_account' => $bank,
                'status' => $status,
                'date' => $date ?? now(),
            ];

            $existing = $requestId !== '' ? \App\Models\Withdrawal::where('request_id', $requestId)->first() : null;
            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                if ($requestId === '') {
                    $requestId = 'WD' . rand(1000, 9999);
                    while (\App\Models\Withdrawal::where('request_id', $requestId)->exists()) {
                        $requestId = 'WD' . rand(1000, 9999);
                    }
                }
                \App\Models\Withdrawal::create(array_merge($payload, ['request_id' => $requestId]));
                $inserted++;
            }
        }

        return response()->json(['status' => true, 'inserted' => $inserted, 'updated' => $updated, 'skipped' => $skipped]);
    }
}