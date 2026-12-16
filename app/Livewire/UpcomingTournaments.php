<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use Illuminate\Support\Facades\Auth;

class UpcomingTournaments extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $mode = '';
    public $perPage = 6;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingMode()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Tournament::query()
            ->where('status', 'upcoming')
            ->visibleOnWebsite()
            ->where('created_at', '<=', now())
            ->where('start_at', '>', now())
            ->whereHas('user', function ($query) {
                $query->where('userType', 'owner');
            });

        // Search by tournament title
        if (trim($this->search) !== '') {
            $query->where('title', 'like', '%' . trim($this->search) . '%');
        }

        // Filter by mode
        if ($this->mode !== '') {
            $query->where('mode', $this->mode);
        }

         $upcomingTournament = Tournament::where('status', 'upcoming')
            ->latest()
            ->paginate(12);

        // Registered tournaments
        $registeredTournamentIds = [];

        if (Auth::check()) {
            $registeredTournamentIds = TournamentRegistration::where(
                'user_id',
                Auth::id()
            )
                ->pluck('tournament_id')
                ->toArray();
        }

        return view('livewire.upcoming-tournaments', [
            'upcomingTournament' => $upcomingTournament,
            'registeredTournamentIds' => $registeredTournamentIds,
        ]);
    }
}