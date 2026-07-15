<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Menampilkan daftar pengumuman
     */
    public function index()
    {
        $announcements = Announcement::latest()
            ->paginate(10);

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }

    /**
     * Form tambah pengumuman
     */
    public function create()
    {
        return view('admin.announcements.create');
    }

    /**
     * Simpan pengumuman
     */
    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|max:150',

            'content' => 'required',

            'status' => 'required|in:draft,published',

        ]);

        Announcement::create([

            'title' => $request->title,

            'content' => $request->content,

            'status' => $request->status,

            'published_at' => $request->status == 'published'
                ? now()
                : null,

        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Pengumuman berhasil ditambahkan.'
            );
    }

    /**
     * Detail pengumuman
     */
    public function show($id)
    {
        $announcement = Announcement::findOrFail($id);

        return view(
            'admin.announcements.show',
            compact('announcement')
        );
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);

        return view(
            'admin.announcements.edit',
            compact('announcement')
        );
    }

    /**
     * Update pengumuman
     */
    public function update(Request $request, $id)
    {
        $request->validate([

            'title' => 'required|max:150',

            'content' => 'required',

            'status' => 'required|in:draft,published',

        ]);

        $announcement = Announcement::findOrFail($id);

        $announcement->update([

            'title' => $request->title,

            'content' => $request->content,

            'status' => $request->status,

            'published_at' => $request->status == 'published'
                ? now()
                : null,

        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Pengumuman berhasil diperbarui.'
            );
    }

    /**
     * Hapus pengumuman
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Pengumuman berhasil dihapus.'
            );
    }
}
