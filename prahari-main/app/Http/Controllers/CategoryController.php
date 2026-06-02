<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // PAGE
    public function categories()
    {
        return view('admin.categories');
    }

    // DATATABLE
    public function getCategories()
    {
        $data = Category::select('categories.*');

        return datatables()->of($data)
            ->addIndexColumn()

            ->addColumn('action', function($row){
                return '
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'amount' => 'required'
        ]);

        Category::create($request->all());

        return response()->json(['message' => 'Category added successfully']);
    }

    // EDIT
    public function edit($id)
    {
        return response()->json(Category::findOrFail($id));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->all());

        return response()->json(['message' => 'Category updated successfully']);
    }

    // DELETE
    public function delete($id)
    {
        Category::findOrFail($id)->delete();

        return response()->json(['message' => 'Category deleted successfully']);
    }

    // IMPORT
    public function import(Request $request)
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

        // Normalise / map header aliases
        $aliases = [
            'type' => 'type',
            'category' => 'type',
            'category type' => 'type',
            'category_type' => 'type',
            'violation' => 'type',
            'violation type' => 'type',
            'amount' => 'amount',
            'fine' => 'amount',
            'fine amount' => 'amount',
            'fine_amount' => 'amount',
            'price' => 'amount',
        ];

        $headers = array_map(function ($header) use ($aliases) {
            $header = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}]/u', '', $header);
            $clean = strtolower(trim(str_replace('"', '', $header)));
            return $aliases[$clean] ?? $clean;
        }, $headers);

        foreach (['type', 'amount'] as $req) {
            if (!in_array($req, $headers)) {
                fclose($handle);
                return response()->json([
                    'status' => false,
                    'message' => "Missing required column: '" . ucfirst($req) . "' in CSV headers."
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

            $type = trim($data['type']);
            $amount = trim($data['amount']);

            if ($type === '' || $amount === '' || !is_numeric($amount)) {
                $skipped++;
                continue;
            }

            $existing = Category::whereRaw('LOWER(type) = ?', [strtolower($type)])->first();

            if ($existing) {
                if ((string) $existing->amount === (string) $amount) {
                    $skipped++;
                } else {
                    $existing->update(['amount' => $amount]);
                    $updated++;
                }
            } else {
                Category::create(['type' => $type, 'amount' => $amount]);
                $inserted++;
            }
        }

        fclose($handle);

        return response()->json([
            'status' => true,
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped,
        ]);
    }
}