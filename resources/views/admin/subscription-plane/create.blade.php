
@extends('admin.master')

@section('title', 'Create Subscription Plan')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Create Subscription Plan</h4>
            <p class="text-muted mb-0">
                Create a new tournament subscription package.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('subscription-plans.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    {{-- Plan Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Plan Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Premium Plan" required>
                    </div>

                    {{-- Slug --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Plan Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="premium-plan">
                    </div>

                    {{-- Price --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price (BDT) *</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price') }}" min="0" step="0.01" placeholder="100" required>
                    </div>

                    {{-- Duration --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Duration (Days) *</label>
                        <input type="number" name="duration_months" class="form-control" value="{{ old('duration_months', 30) }}" min="1" placeholder="30" required>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe your subscription plan">{{ old('description') }}</textarea>
                    </div>

                    {{-- Features --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Plan Features</label>
                        <div id="featureContainer">
                            @php
                                $features = old('features', ['']);
                            @endphp
                            @foreach($features as $feature)
                                <div class="input-group mb-2 feature-item">
                                    <input type="text" name="features[]" class="form-control" value="{{ $feature }}" placeholder="Enter plan feature">

                                    <button type="button"
                                            class="btn btn-outline-danger remove-feature">
                                        Remove
                                    </button>

                                </div>
                            @endforeach

                        </div>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                id="addFeature">
                            + Add Feature
                        </button>

                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Plan Status *
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="1"
                                {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        Create Subscription Plan
                    </button>

                    <a href="{{ url()->previous() }}"
                       class="btn btn-light px-4">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const container = document.getElementById('featureContainer');
        const addButton = document.getElementById('addFeature');

        addButton.addEventListener('click', function () {

            const wrapper = document.createElement('div');

            wrapper.className = 'input-group mb-2 feature-item';

            wrapper.innerHTML = `
                <input type="text"
                       name="features[]"
                       class="form-control"
                       placeholder="Enter plan feature">

                <button type="button"
                        class="btn btn-outline-danger remove-feature">
                    Remove
                </button>
            `;

            container.appendChild(wrapper);
        });

        container.addEventListener('click', function (event) {

            if (event.target.classList.contains('remove-feature')) {
                event.target.closest('.feature-item').remove();
            }

        });

    });
</script>
@endpush
