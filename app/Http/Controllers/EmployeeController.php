<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();
        
        if ($request->has('search')) {
            $query->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('employee_id', 'like', "%{$request->search}%");
        }
        
        if ($request->has('department')) {
            $query->where('department', $request->department);
        }
        
        $employees = $query->paginate(15);
        $totalEmployees = Employee::count();
        $maleCount = Employee::where('gender', 'male')->count();
        $femaleCount = Employee::where('gender', 'female')->count();
        $departments = Employee::select('department')->distinct()->pluck('department');
        
        return view('admin.employees.index', compact('employees', 'totalEmployees', 'maleCount', 'femaleCount', 'departments'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('employee-photos', 'public');
            $validated['photo'] = $path;
        }
        
    $employee =   Employee::create($validated);
        
        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee created successfully. ID: ' . $employee->employee_id);
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric',
            'status' => 'required|in:active,inactive,on_leave',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $path = $request->file('photo')->store('employee-photos', 'public');
            $validated['photo'] = $path;
        }
        
        $employee->update($validated);
        
        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee updated successfully');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        
        $employee->delete();
        
        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully');
    }
    
    public function generateId(Employee $employee)
    {
        return response()->json([
            'employee_id' => $employee->employee_id,
            'employee' => $employee
        ]);
    }
}