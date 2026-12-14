<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['user.roles', 'assignedProperties'])->latest()->paginate(15);
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $roles = Role::whereNotIn('name', ['customer', 'property-owner'])->get();
        return view('admin.employees.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'required|string|max:20',
            'position'  => 'required|string|max:100',
            'role'      => 'required|exists:roles,name',
            'hire_date' => 'required|date',
            'salary'    => 'nullable|numeric|min:0',
            'password'  => 'required|string|min:8',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'              => $request->name,
                'email'             => $request->email,
                'phone'             => $request->phone,
                'password'          => Hash::make($request->password),
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            $user->assignRole($request->role);

            Employee::create([
                'user_id'       => $user->id,
                'employee_code' => 'EMP-' . strtoupper(Str::random(5)),
                'position'      => $request->position,
                'phone'         => $request->phone,
                'hire_date'     => $request->hire_date,
                'salary'        => $request->salary,
                'currency'      => 'USD',
            ]);

            DB::commit();

            return redirect()->route('admin.employees.index')->with('success', "Staff member '{$user->name}' created.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Employee $employee)
    {
        $employee->load(['user.roles', 'assignedProperties.location']);
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $roles = Role::whereNotIn('name', ['customer', 'property-owner'])->get();
        $employee->load('user.roles');
        return view('admin.employees.edit', compact('employee', 'roles'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $employee->user_id,
            'phone'     => 'required|string|max:20',
            'position'  => 'required|string|max:100',
            'role'      => 'required|exists:roles,name',
            'hire_date' => 'required|date',
            'salary'    => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $employee->user->update([
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);
            $employee->user->syncRoles([$request->role]);
            $employee->update([
                'position'  => $request->position,
                'phone'     => $request->phone,
                'hire_date' => $request->hire_date,
                'salary'    => $request->salary,
            ]);
            DB::commit();
            return redirect()->route('admin.employees.index')->with('success', "Employee updated.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
