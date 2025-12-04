<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Carbon\Carbon;

class TicketController extends Controller
{
    // Tampilkan Dashboard List Tiket dengan Fitur Search & Filter
    public function index(Request $request)
    {
        // Mulai Query Builder
        $query = Ticket::query();

        // 1. Logic Pencarian (Jika ada input 'search')
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%'.$request->search.'%')
                  ->orWhere('title', 'like', '%'.$request->search.'%');
            });
        }

        // 2. Logic Filter Status (Jika ada input 'status')
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 3. Urutkan: Open dulu, baru deadline terdekat
        $tickets = $query->orderBy('status', 'asc')
                         ->orderBy('deadline_at', 'asc')
                         ->get();

        return view('tickets.index', compact('tickets'));
    }

    // Tampilkan Form Buat Tiket
    public function create()
    {
        return view('tickets.create');
    }

    // Simpan Tiket Baru (LOGIC SLA DISINI)
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required',
            'customer_address' => 'required',
            'title' => 'required',
            'priority' => 'required',
        ]);

        // === LOGIC PENENTUAN DEADLINE (SLA) ===
        $currentTime = Carbon::now();

        if ($request->priority == 'High') {
            // High = Harus selesai dalam 4 Jam
            $deadline = $currentTime->addHours(4);
        } elseif ($request->priority == 'Medium') {
            // Medium = Harus selesai dalam 12 Jam
            $deadline = $currentTime->addHours(12);
        } else {
            // Low = Harus selesai dalam 24 Jam
            $deadline = $currentTime->addHours(24);
        }

        // Masukkan deadline ke data yang mau disimpan
        $data['deadline_at'] = $deadline;
        $data['status'] = 'Open';

        Ticket::create($data);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibuat!');
    }

    // Update Status (Misal jadi Done)
    public function markAsDone($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update(['status' => 'Done']);
        return back()->with('success', 'Tiket diselesaikan!');
    }

    // Hapus Tiket
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();
        
        return back()->with('success', 'Tiket berhasil dihapus!');
    }
}