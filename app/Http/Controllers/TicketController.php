<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket; 
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function store(Request $request) 
    {
     
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'location' => 'required',
            'image' => 'required|image|mimes:jpg,png|max:2048', 
        ]);

        $path = $request->file('image')->store('complaints', 'public');

        Ticket::create([
            'user_id' => Auth::id(), 
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'image_path' => $path,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim!');
    }

    public function create() {
        $categories = \App\Models\Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function index() {
        if (Auth::user()->is_admin) { // Pakai Auth:: besar
            $tickets = Ticket::with('category', 'user')->latest()->get();
        } else {
            $tickets = Ticket::with('category')->where('user_id', Auth::id())->latest()->get();
        }
        return view('dashboard', compact('tickets'));
    }

    public function show(Ticket $ticket) {
        $ticket->load('category', 'user', 'comments.user');
        return view('tickets.show', compact('ticket'));
    }


        public function updateStatus(Request $request, Ticket $ticket) {
            if (!Auth::user()->is_admin) {
                abort(403); 
            }

            $ticket->update([
                'status' => $request->status
            ]);

            return redirect()->back()->with('success', 'Status berhasil diperbarui!');
        }

        public function addComment(Request $request, Ticket $ticket) {
        $request->validate([
            'message' => 'required'
        ]);

        \App\Models\Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}