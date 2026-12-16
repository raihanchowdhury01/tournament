<div>

    {{-- Search & Filters --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <input type="search" class="form-control" placeholder="Search tournament..."
                wire:model.live.debounce.400ms="search">
        </div>

        <div class="col-md-3">
            <select class="form-select" wire:model.live="mode">
                <option value="">All Modes</option>
                <option value="solo">Solo</option>
                <option value="duo">Duo</option>
                <option value="squad">Squad</option>
            </select>
        </div>

        <div class="col-md-3">
            <select class="form-select" wire:model.live="perPage">
                <option value="6">6 per page</option>
                <option value="12">12 per page</option>
                <option value="24">24 per page</option>
            </select>
        </div>

    </div>

    {{-- Loading Indicator --}}
    <div wire:loading class="text-center py-3">
        <div class="spinner-border text-primary"></div>
        <p class="text-secondary mt-2">Loading tournaments...</p>
    </div>

    {{-- Tournament Grid --}}


</div>
