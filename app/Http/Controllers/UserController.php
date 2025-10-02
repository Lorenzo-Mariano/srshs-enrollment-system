<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Sheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserController extends Controller
{
    // List users with filters
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('name', 'like', '%' . $request->search . '%')
                                      ->orWhere('email', 'like', '%' . $request->search . '%'));
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    // Show create form
    public function create(): View
    {
        return view('users.create');
    }

    // Store new user
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255','unique:users,email'],
            'password' => ['required','confirmed',Rules\Password::defaults()],
            'role' => ['required','string','in:Admin,Registrar,Academic Head,Teacher,Students'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', "User created successfully!");
    }

    // Edit form
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    // Update user
        public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255','unique:users,email,'.$user->id],
            'role' => ['required','string','in:Admin,Registrar,Academic Head,Teacher,Students'],
            'password' => ['nullable','confirmed', Rules\Password::defaults()],
        ]);

        $data = $request->only('name','email','role');

        // Update password only if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', "User updated successfully!");
    }

   // Delete user
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', "User deleted successfully!");
    }

    // Get filtered users (for export)
    private function getFilteredUsers(Request $request): Collection
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('name','like','%'.$request->search.'%')
                                      ->orWhere('email','like','%'.$request->search.'%'));
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        return $query->get();
    }

    // Excel Export
    public function reportExcel(Request $request)
    {
        $users = $this->getFilteredUsers($request);

        return Excel::download(new class($users) implements FromCollection {
            private $users;
            public function __construct($users) { $this->users = $users; }
            public function collection() {
                return $this->users->map(fn($u) => [
                    'ID'=>$u->id,
                    'Name'=>$u->name,
                    'Email'=>$u->email,
                    'Role'=>$u->role,
                ]);
            }
        }, 'users_report.xlsx');
    }

    // PDF Export
    public function reportPdf(Request $request)
    {
        $users = $this->getFilteredUsers($request);
        $pdf = Pdf::loadView('reports.users', compact('users'));
        return $pdf->download('users_report.pdf');
    }

    // CSV Export
    public function reportCsv(Request $request)
    {
        $users = $this->getFilteredUsers($request);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_report.csv"',
        ];

        $callback = function() use ($users) {
            $handle = fopen('php://output','w');
            fputcsv($handle, ['ID','Name','Email','Role']);
            foreach($users as $u) {
                fputcsv($handle, [$u->id,$u->name,$u->email,$u->role]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
