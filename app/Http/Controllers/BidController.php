<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless($project->isOpen(), 403, 'Proyek ini sudah tidak menerima penawaran.');

        $this->clean($request, ['proposal']);

        $data = $request->validate([
            'price' => ['required', 'integer', 'min:1'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'proposal' => ['required', 'string'],
        ]);

        $already = $project->bids()->where('developer_id', $request->user()->id)->exists();

        if ($already) {
            return back()->withErrors(['price' => 'Kamu sudah mengajukan penawaran untuk proyek ini.']);
        }

        $project->bids()->create($data + ['developer_id' => $request->user()->id]);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Penawaran berhasil dikirim.');
    }

    public function pick(Bid $bid)
    {
        DB::transaction(function () use ($bid) {
            $project = Project::lockForUpdate()->findOrFail($bid->project_id);

            abort_unless((int) $project->client_id === (int) auth()->id(), 403, 'Ini bukan proyek kamu.');
            abort_unless($project->status === 'open', 403, 'Proyek sudah ditutup.');

            $project->bids()->where('id', '!=', $bid->id)->update(['status' => 'rejected']);
            $bid->update(['status' => 'accepted']);
            $project->update(['status' => 'closed']);
        });

        return redirect()
            ->route('projects.show', $bid->project_id)
            ->with('status', 'Pemenang berhasil dipilih.');
    }
}