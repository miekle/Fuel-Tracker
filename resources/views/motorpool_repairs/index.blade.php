@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        min-height: 100vh;
        background-attachment: fixed;
    }
    th, td {
        text-align: center;
    }
    .page-title {
        font-weight: 700;
        font-size: 1.6rem;
        color: #333;
    }
    .card {
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border: none;
        background: #fff;
    }
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }
    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 320px;
    }
    .search-wrapper input {
        padding-left: 2.2rem;
        border-radius: 8px;
    }
    .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #6c757d;
    }
    .table {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .table thead {
        background: #f1f3f5;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(13,110,253,0.06);
        transition: background 0.2s ease;
    }
    .badge {
        border-radius: 20px;
        font-size: 0.75rem;
        padding: 0.4em 0.7em;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .release-fields {
        display: none;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Motorpool Repairs</h2>
        @role('motorpool')
        <a href="{{ route('motorpool_repairs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Repair
        </a>
        @endrole
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅ Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div class="search-wrapper mb-2 mb-md-0">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="search-input" class="form-control" placeholder="Search repairs...">
            </div>
        </div>
    </div>

    @php
        $statusOptions = [
            'under-repair' => 'Under Repair',
            'released' => 'Released',
            'unserviceable' => 'Unserviceable',
        ];
    @endphp

    <div class="card mb-4">
        <div class="card-body">
            <ul class="nav nav-pills gap-2 flex-wrap">
                @foreach($statusOptions as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ ($status ?? 'under-repair') === $key ? 'active' : '' }}"
                           href="{{ route('motorpool_repairs.index', ['status' => $key]) }}">
                            {{ $label }}
                            <span class="badge bg-light text-dark ms-2">
                                {{ $statusCounts[$key] ?? 0 }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    @php
        $currentStatus = $status ?? 'under-repair';
        $canManage = auth()->user()?->hasRole('motorpool');
        $showActionColumn = $canManage && in_array($currentStatus, ['under-repair', 'unserviceable']);
        $columnCountMap = [
            'under-repair' => $showActionColumn ? 11 : 10,
            'released' => 10,
            'unserviceable' => $showActionColumn ? 9 : 8,
        ];
        $columnCount = $columnCountMap[$currentStatus] ?? 10;
    @endphp

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle" id="repairs-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vehicle</th>
                    <th>Fuel Type</th>
                    @if($currentStatus === 'under-repair')
                        <th>Inspection Findings</th>
                        <th>Recommended Action</th>
                        <th>Date Received</th>
                        <th>Estimated Completion</th>
                    @elseif($currentStatus === 'released')
                        <th>Inspection Findings</th>
                        <th>Action Taken</th>
                        <th>Date Received</th>
                        <th>Date of Release</th>
                    @else
                        <th>Issue</th>
                        <th>Date Received</th>
                    @endif
                    <th>Date & Time Encoded</th>
                    <th>Encoded By</th>
                    <th>Status</th>
                    @if($showActionColumn)
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($repairs as $repair)
                <tr>
                    <td>{{ $repair->id }}</td>
                    <td>{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }} ({{ $repair->vehicle->plate_number }})</td>
                    <td>
                        <span class="badge bg-info">{{ $repair->vehicle->fuel_type_labels ?? 'N/A' }}</span>
                    </td>

                    @if($currentStatus === 'under-repair')
                        <td>{{ $repair->inspection_findings ?? 'N/A' }}</td>
                        <td>{{ $repair->recommended_action ?? 'N/A' }}</td>
                        <td>{{ $repair->date_received->format('M d, Y h:i A') }}</td>
                        <td>{{ $repair->estimated_completion_date?->format('M d, Y') ?? 'N/A' }}</td>
                    @elseif($currentStatus === 'released')
                        <td>{{ $repair->inspection_findings ?? 'N/A' }}</td>
                        <td>{{ $repair->action_taken ?? 'N/A' }}</td>
                        <td>{{ $repair->date_received->format('M d, Y h:i A') }}</td>
                        <td>{{ $repair->date_of_release?->format('M d, Y h:i A') ?? 'N/A' }}</td>
                    @else
                        <td>{{ $repair->inspection_findings ?? 'N/A' }}</td>
                        <td>{{ $repair->date_received->format('M d, Y h:i A') }}</td>
                    @endif

                    <td>{{ $repair->created_at?->format('M d, Y h:i A') ?? 'N/A' }}</td>
                    <td>{{ $repair->recorder->first_name ?? '' }} {{ $repair->recorder->last_name ?? '' }}</td>
                    <td>
                        @php
                            $statusClass = match($repair->status) {
                                'released' => 'success',
                                'unserviceable' => 'danger',
                                default => 'warning'
                            };

                            $statusLabel = match($repair->status) {
                                'under-repair' => 'Under Repair',
                                default => ucfirst(str_replace('-', ' ', $repair->status))
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>

                    @if($showActionColumn)
                        <td>
                            @if($currentStatus === 'under-repair')
                                <a href="{{ route('motorpool_repairs.edit', $repair->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            @endif

                            <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#updateStatusModal-{{ $repair->id }}">
                                <i class="bi bi-pencil-square"></i> Update Status
                            </button>
                        </td>
                    @endif
                </tr>

                <!-- Update Status Modal -->
                <div class="modal fade" id="updateStatusModal-{{ $repair->id }}" tabindex="-1" aria-labelledby="updateStatusModalLabel-{{ $repair->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('motorpool_repairs.updateStatus', $repair->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="updateStatusModalLabel-{{ $repair->id }}">
                                        Update Status - Repair ID #{{ $repair->id }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body d-flex flex-column gap-3">
                                    <div>
                                        <label for="status-{{ $repair->id }}">Repair Status</label>
                                        <select name="status" id="status-{{ $repair->id }}" class="form-select" required>
                                            <option value="under-repair" {{ $repair->status === 'under-repair' ? 'selected' : '' }}>Under Repair</option>
                                            <option value="released" {{ $repair->status === 'released' ? 'selected' : '' }}>Released</option>
                                            <option value="unserviceable" {{ $repair->status === 'unserviceable' ? 'selected' : '' }}>Unserviceable</option>
                                        </select>
                                    </div>

                                    <div class="release-fields" data-repair="{{ $repair->id }}" style="{{ $repair->status === 'released' ? '' : 'display:none' }}">
                                        <label for="action_taken-{{ $repair->id }}">Action Taken</label>
                                        <textarea name="action_taken" id="action_taken-{{ $repair->id }}" class="form-control" rows="3" placeholder="Describe the action taken" {{ $repair->status === 'released' ? '' : 'disabled' }}>{{ $repair->action_taken }}</textarea>
                                    </div>

                                    <div>
                                        <label for="date_of_release-{{ $repair->id }}">Date of Release</label>
                                        <input type="datetime-local" name="date_of_release" id="date_of_release-{{ $repair->id }}" class="form-control"
                                               value="{{ $repair->date_of_release?->format('Y-m-d\TH:i') }}"
                                               {{ $repair->status === 'released' ? '' : 'disabled' }}>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="{{ $columnCount }}" class="text-center py-4">
                        <em>No motorpool repairs found for this status.</em>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#repairs-table tbody tr');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    // Handle Date of Release and Action Taken fields based on status selection
    document.querySelectorAll('[id^="status-"]').forEach(function(statusSelect) {
        const repairId = statusSelect.id.replace('status-', '');
        const dateOfReleaseInput = document.getElementById('date_of_release-' + repairId);
        const releaseWrapper = document.querySelector('.release-fields[data-repair="' + repairId + '"]');
        const actionTakenInput = releaseWrapper ? releaseWrapper.querySelector('textarea') : null;

        function syncReleaseFields() {
            const isReleased = statusSelect.value === 'released';

            if (dateOfReleaseInput) {
                dateOfReleaseInput.disabled = !isReleased;
                if (!isReleased) {
                    dateOfReleaseInput.value = '';
                }
            }

            if (releaseWrapper && actionTakenInput) {
                releaseWrapper.style.display = isReleased ? 'block' : 'none';
                actionTakenInput.disabled = !isReleased;
                if (!isReleased) {
                    actionTakenInput.value = '';
                }
            }
        }

        syncReleaseFields();
        statusSelect.addEventListener('change', syncReleaseFields);
    });
});
</script>
@endsection

