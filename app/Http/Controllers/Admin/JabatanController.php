<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JabatanController extends Controller
{
    public function index(): View
    {
        $jabatanList = Jabatan::withCount('employees')->orderBy('name')->get();

        return view('admin.jabatan.index', compact('jabatanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:jabatan,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Jabatan::create($validated);

        return back()->with('success', "Jabatan \"{$validated['name']}\" berhasil dibuat.");
    }

    public function show(Jabatan $jabatan): View
    {
        $jabatan->loadCount('employees');

        $assigned = $jabatan->employees()->orderBy('name')->get();

        $available = User::where('role', 'employee')
            ->where(fn ($q) => $q->whereNull('jabatan_id')->orWhere('jabatan_id', '!=', $jabatan->id))
            ->orderBy('name')
            ->get();

        return view('admin.jabatan.show', compact('jabatan', 'assigned', 'available'));
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:jabatan,name,'.$jabatan->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $jabatan->update($validated);

        return back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        $name = $jabatan->name;
        $jabatan->employees()->update(['jabatan_id' => null]);
        $jabatan->delete();

        return back()->with('success', "Jabatan \"{$name}\" berhasil dihapus.");
    }

    public function assign(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'user_ids'   => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $count = User::whereIn('id', $validated['user_ids'])
            ->where('role', 'employee')
            ->update(['jabatan_id' => $jabatan->id]);

        return back()->with('success', "{$count} karyawan berhasil ditetapkan ke jabatan \"{$jabatan->name}\".");
    }

    public function unassign(Jabatan $jabatan, User $user): RedirectResponse
    {
        $user->update(['jabatan_id' => null]);

        return back()->with('success', "{$user->name} berhasil dilepas dari jabatan \"{$jabatan->name}\".");
    }
}
