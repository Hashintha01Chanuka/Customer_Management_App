<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTicketController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@vampior.com') {
            abort(403, 'Access denied. Admin only.');
        }
    }

    // Show all tickets
    public function index()
    {
        $this->checkAdmin();

        $tickets = Ticket::with('user')->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    // Show single ticket with replies
    public function show(Ticket $ticket)
    {
        $this->checkAdmin();

        $ticket->load('replies.user');
        return view('admin.tickets.show', compact('ticket'));
    }

    // Admin reply and update status (combined)
    public function reply(Request $request, Ticket $ticket)
    {
        $this->checkAdmin();

        $request->validate([
            'message' => 'required|string',
            'status' => 'required|in:Open,In Progress,Resolved'
        ]);

        // Create the reply
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        // Update the ticket status
        $ticket->update(['status' => $request->status]);

        return redirect()->route('admin.tickets.index')->with('success', 'Reply sent and ticket status updated successfully.');
    }
}
