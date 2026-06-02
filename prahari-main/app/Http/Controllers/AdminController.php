<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.admins');
    }

    public function getAdmins()
    {
        $data = User::whereIn('role', ['admin', 'sub-admin', 'user'])->select('users.*');

        return datatables()->of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                if ($row->id == 1) {
                    return '
                        <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    ';
                }
                return '
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 editBtn" data-id="'.$row->id.'" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <a href="javascript:void(0);" class="text-dark fs-5 mx-1 deleteBtn" data-id="'.$row->id.'" title="Delete"><i class="bi bi-trash"></i></a>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,sub-admin,user'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json(['message' => 'Admin created successfully']);
    }

    public function edit($id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,sub-admin,user'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json(['message' => 'Admin updated successfully']);
    }

    public function delete($id)
    {
        if ($id == 1) {
            return response()->json(['message' => 'The Master Admin cannot be deleted!'], 403);
        }
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'Admin deleted successfully']);
    }
}
