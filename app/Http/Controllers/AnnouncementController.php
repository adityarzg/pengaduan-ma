<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /** Cek akses – hanya admin */
    private function authorizeAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin yang dapat mengelola pengumuman.');
        }
    }

    /** Daftar semua pengumuman */
    public function index()
    {
        $this->authorizeAdmin();
        $announcements = Announcement::latest('created_at')->paginate(15);
        return view('admin.announcements.index', compact('announcements'));
    }

    /** Form buat pengumuman baru */
    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.announcements.form', ['announcement' => null]);
    }

    /** Simpan pengumuman baru */
    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'published_at' => 'nullable|date',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active']    = $request->boolean('is_active', true);
        $validated['published_at'] = $request->published_at ?? now();

        Announcement::create($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat dan dipublikasikan.');
    }

    /** Form edit pengumuman */
    public function edit(Announcement $announcement)
    {
        $this->authorizeAdmin();
        return view('admin.announcements.form', compact('announcement'));
    }

    /** Update pengumuman */
    public function update(Request $request, Announcement $announcement)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'published_at' => 'nullable|date',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active']    = $request->boolean('is_active', true);
        $validated['published_at'] = $request->published_at ?? $announcement->published_at ?? now();

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /** Hapus pengumuman */
    public function destroy(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->delete();
        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /** Toggle aktif/nonaktif */
    public function toggle(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->update(['is_active' => !$announcement->is_active]);
        $status = $announcement->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.announcements.index')
            ->with('success', "Pengumuman berhasil {$status}.");
    }
}
