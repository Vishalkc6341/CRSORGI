<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserDetails;
use App\Enums\UserRole;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        try {
            $query = User::with(['userDetails','creator'])->where('delete_status', 0);
            
            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            // Filter by role (supports string enum value or numeric id)
            if ($request->has('role') && $request->role !== null && $request->role !== '') {
                if (is_numeric($request->role)) {
                    $roleEnum = UserRole::fromId((int)$request->role);
                    if ($roleEnum) {
                        $query->where('role', $roleEnum->value);
                    }
                } else {
                    $query->where('role', $request->role);
                }
            }
            
            // Pagination
            $perPage = $request->get('per_page', 15);
            $users = $query->paginate($perPage);
            
            return view('admin.users.index', compact('users'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error retrieving users: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                // Mobile must be exactly 10 digits
                'mobile' => 'required|digits:10|unique:users,mobile',
                'password' => 'required|string|min:8',
                'balance' => 'required|numeric|min:0|max:10000',
                // accept either enum string value or numeric id
                'role' => ['required', function($attr, $value, $fail) {
                    if (is_numeric($value)) {
                        if (!UserRole::fromId((int)$value)) {
                            $fail('Invalid role id.');
                        }
                    } else if (!in_array($value, UserRole::values(), true)) {
                        $fail('Invalid role value.');
                    }
                }],
                'state' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'createdById' => 'required|integer',
                'createdByRole' => 'required|string'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => $request->password,
                'balance' => $request->balance,
                // 'balance_before' => $request->balance,
                // 'balance_after' => $request->balance,
                'visible_password' => $request->password,
                'role' => is_numeric($request->role) ? (UserRole::fromId((int)$request->role)?->value) : $request->role,
                'created_by' => $request->createdById,
                'created_by_role' => $request->createdByRole
            ]);

            // Create user details
            UserDetails::create([
                'user_id' => $user->id,
                'state' => $request->state,
                'city' => $request->city,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect()->route('admin.users.show', $user->id)->with('success', 'User created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating user: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        try {
            $user = User::with(['userDetails','creator'])->find($id);
            
            if (!$user) {
                return redirect()->route('admin.users')->with('error', 'User not found');
            }

            return view('admin.users.show', compact('user'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error retrieving user: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        try {
            $user = User::with('userDetails')->find($id);
            
            if (!$user) {
                return redirect()->route('admin.users')->with('error', 'User not found');
            }

            return view('admin.users.edit', compact('user'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error retrieving user: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::with('userDetails')->find($id);
            
            if (!$user) {
                return redirect()->route('admin.users')->with('error', 'User not found');
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|unique:users,email,' . $id,
                'mobile' => 'sometimes|required|digits:10|unique:users,mobile,' . $id,
                'password' => 'sometimes|required|string|min:8',
                // 'balance' => 'sometimes|required|numeric|min:0',
                'role' => ['sometimes','required', function($attr, $value, $fail) {
                    if (is_numeric($value)) {
                        if (!UserRole::fromId((int)$value)) {
                            $fail('Invalid role id.');
                        }
                    } else if (!in_array($value, UserRole::values(), true)) {
                        $fail('Invalid role value.');
                    }
                }],
                'state' => 'sometimes|required|string|max:255',
                'city' => 'sometimes|required|string|max:255',
                'status' => 'sometimes|required|integer|in:0,1'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            // Update user
            $userData = $request->only(['name', 'email', 'mobile', 'role', 'status']);
            if ($request->has('password')) {
                $userData['password'] = $request->password;
                $userData['visible_password'] = $request->password;
            }
            $user->update($userData);

            // Update user details
            if ($user->userDetails) {
                $user->userDetails->update($request->only([ 'state', 'city']));
            } else {
                UserDetails::create([
                    'user_id' => $user->id,
                    'state' => $request->state ?? '',
                    'city' => $request->city ?? '',
                    'status' => 'active' // Default status for userDetails
                ]);
            }

            DB::commit();

            return redirect()->route('admin.users')->with('success', 'User updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                return redirect()->route('admin.users')->with('error', 'User not found');
            }

            DB::beginTransaction();

            // Soft delete: mark delete_status = 1 (do not remove related records)
            $user->update(['delete_status' => 1]);

            DB::commit();

            return redirect()->route('admin.users')->with('success', 'User deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting user: ' . $e->getMessage());
        }
    }

    /**
     * Update user status
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                return redirect()->route('admin.users')->with('error', 'User not found');
            }

            $validator = Validator::make($request->all(), [
                'status' => 'required|integer|in:0,1'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with('error', 'Invalid status value');
            }

            $user->update(['status' => $request->status]);

            return redirect()->back()->with('success', 'User status updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating user status: ' . $e->getMessage());
        }
    }

    /**
     * Get user statistics
     */
    public function statistics()
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('status', 1)->count(),
                'inactive_users' => User::where('status', 0)->count(),
                'admin_count' => User::where('role', \App\Enums\UserRole::ADMIN->value)->count(),
                'users_by_role' => User::select('role', DB::raw('count(*) as count'))
                    ->groupBy('role')
                    ->get()
                    ->pluck('count', 'role')
            ];

            return view('admin.users.statistics', compact('stats'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error retrieving statistics: ' . $e->getMessage());
        }
    }

    /**
     * Get users list for AJAX requests (for service usage modal)
     */
    public function getUsersList()
    {
        try {
            $users = User::select('id', 'name', 'email', 'balance')
                ->where('role', '!=', 'admin') // Exclude admins from service usage
                ->orderBy('name')
                ->get();

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error retrieving users: ' . $e->getMessage()], 500);
        }
    }
}