<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('index');
    }

  public function list(Request $request)
{
    $employees = Employee::select('*');

    return datatables()->of($employees)
        ->addColumn('avatar', function ($row) {
            if ($row->avatar) {
                return '<img src="/uploads/avatars/'.$row->avatar.'" width="40" />';
            }
            return '—';
        })
        ->addColumn('actions', function ($row) {
            return '
                <button class="btn btn-sm btn-primary editEmployee" data-id="'.$row->id.'">
                    Edit
                </button>
                <button class="btn btn-sm btn-danger deleteEmployee" data-id="'.$row->id.'">
                    Delete
                </button>
            ';
        })
        ->rawColumns(['avatar', 'actions'])
        ->make(true);
}


   public function store(Request $request)
{
    Log::info('Store method called', $request->all());
    
    $request->validate([
        'full_name'   => 'required',
        'email'       => 'required|email',
        'mobile'      => 'required',
        'department'  => 'required',
        'designation' => 'required',
        'avatar'      => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    Log::info('Validation passed');
    
    $avatarName = null;

    if ($request->hasFile('avatar')) {
        Log::info('Avatar file detected');
        $avatarName = time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('uploads/avatars'), $avatarName);
    }

    try {
        $employee = Employee::create([
            'full_name'   => $request->full_name,
            'email'       => $request->email,
            'mobile'      => $request->mobile,
            'department'  => $request->department,
            'designation' => $request->designation,
            'avatar'      => $avatarName,
        ]);
        
        Log::info('Employee created successfully', $employee->toArray());
        
        return response()->json(['success' => true, 'message' => 'Employee created']);
        
    } catch (\Exception $e) {
        Log::error('Error creating employee: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

    public function show($id)
{
    $employee = Employee::findOrFail($id);
    return response()->json($employee);
}

public function update(Request $request, $id)
{
    $request->validate([
        'full_name'   => 'required',
        'email'       => 'required|email|unique:employees,email,'.$id,
        'mobile'      => 'required',
        'department'  => 'required',
        'designation' => 'required',
        'avatar'      => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    $employee = Employee::findOrFail($id);
    
    $avatarName = $employee->avatar;

    if ($request->hasFile('avatar')) {
        // Delete old avatar if exists
        if ($avatarName && file_exists(public_path('uploads/avatars/' . $avatarName))) {
            unlink(public_path('uploads/avatars/' . $avatarName));
        }
        
        $avatarName = time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('uploads/avatars'), $avatarName);
    }

    $employee->update([
        'full_name'   => $request->full_name,
        'email'       => $request->email,
        'mobile'      => $request->mobile,
        'department'  => $request->department,
        'designation' => $request->designation,
        'avatar'      => $avatarName,
    ]);

    return response()->json(['success' => true]);
}

public function destroy($id)
{
    $employee = Employee::findOrFail($id);
    
    // Delete avatar file if exists
    if ($employee->avatar && file_exists(public_path('uploads/avatars/' . $employee->avatar))) {
        unlink(public_path('uploads/avatars/' . $employee->avatar));
    }
    
    $employee->delete();
    
    return response()->json(['success' => true]);
}
}
