<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = TicketCategory::orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(15);

        return view('dashboard.ticket-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.ticket-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ticket_categories,name',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
            'icon' => 'nullable|string|max:255',
            'priority_default' => 'required|in:low,medium,high,critical',
            'sla_hours' => 'required|integer|min:1|max:720',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        
        // Auto-generate sort_order if not provided
        if (!$data['sort_order']) {
            $data['sort_order'] = TicketCategory::max('sort_order') + 1;
        }

        TicketCategory::create($data);

        return redirect()
            ->route('dashboard.ticket-categories.index')
            ->with('success', 'Ticket category created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TicketCategory  $ticketCategory
     * @return \Illuminate\Http\Response
     */
    public function show(TicketCategory $ticketCategory)
    {
        $ticketCategory->load('tickets');
        
        return view('dashboard.ticket-categories.show', compact('ticketCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TicketCategory  $ticketCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(TicketCategory $ticketCategory)
    {
        return view('dashboard.ticket-categories.edit', compact('ticketCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TicketCategory  $ticketCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ticket_categories,name,' . $ticketCategory->id,
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
            'icon' => 'nullable|string|max:255',
            'priority_default' => 'required|in:low,medium,high,critical',
            'sla_hours' => 'required|integer|min:1|max:720',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $ticketCategory->update($data);

        return redirect()
            ->route('dashboard.ticket-categories.index')
            ->with('success', 'Ticket category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TicketCategory  $ticketCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(TicketCategory $ticketCategory)
    {
        // Check if category has tickets
        if ($ticketCategory->tickets()->count() > 0) {
            return redirect()
                ->route('dashboard.ticket-categories.index')
                ->with('error', 'Cannot delete category that has tickets assigned to it.');
        }

        $ticketCategory->delete();

        return redirect()
            ->route('dashboard.ticket-categories.index')
            ->with('success', 'Ticket category deleted successfully.');
    }

    /**
     * Toggle the active status of the specified resource.
     *
     * @param  \App\Models\TicketCategory  $ticketCategory
     * @return \Illuminate\Http\Response
     */
    public function toggleActive(TicketCategory $ticketCategory)
    {
        $ticketCategory->update([
            'is_active' => !$ticketCategory->is_active
        ]);

        $status = $ticketCategory->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('dashboard.ticket-categories.index')
            ->with('success', "Ticket category {$status} successfully.");
    }
}
