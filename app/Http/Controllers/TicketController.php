<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    // Check if current user is admin
    private function isAdmin()
    {
        return Auth::check() && Auth::user()->email === 'admin@vampior.com';
    }

    // Show all tickets - admin sees all, customers see their own
    public function index()
    {
        if ($this->isAdmin()) {
            $tickets = Ticket::with('user')->latest()->get();
            return view('admin.tickets.index', compact('tickets'));
        }

        $tickets = Ticket::where('user_id', Auth::id())->latest()->get();
        return view('customer.tickets.index', compact('tickets'));
    }

    // Show form to create ticket
    public function create()
    {
        return view('customer.tickets.create');
    }

    // Store ticket
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('tickets', 'public');
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'file_path' => $filePath,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket submitted successfully!');
    }

    // Show single ticket with replies
    public function show(Ticket $ticket)
    {
        // Admin can view all tickets, customers only their own
        if (!$this->isAdmin() && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $ticket->load('replies.user');

        if ($this->isAdmin()) {
            return view('admin.tickets.show', compact('ticket'));
        }

        return view('customer.tickets.show', compact('ticket'));
    }

    // Reply to ticket - both admin and customer can reply
    public function reply(Request $request, Ticket $ticket)
    {
        // Admin can reply to any ticket, customers only their own
        if (!$this->isAdmin() && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string'
        ]);

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        return back()->with('success', 'Reply sent!');
    }
}
