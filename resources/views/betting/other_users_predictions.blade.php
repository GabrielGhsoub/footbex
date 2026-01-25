@extends('adminlte::page')

@section('title', 'Other Users\' Predictions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1><i class="fas fa-users mr-2"></i>Other Users' Predictions</h1>
        <a href="{{ route('betting.show_form') }}" class="btn btn-primary btn-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>Back to My Predictions
        </a>
    </div>
@stop

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h3 class="card-title mb-0">
            <i class="fas fa-calendar-week mr-2"></i>
            @if($gameweek)
                Gameweek {{ $gameweek }}
            @else
                Week: {{ $weekIdentifier ?? 'N/A' }}
            @endif
        </h3>
    </div>
    <div class="card-body">
        @if($otherUsersSlips->isEmpty())
            <div class="empty-state text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="lead">No other users have submitted predictions for this week yet.</p>
                <a href="{{ route('betting.show_form') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-1"></i>Back to My Predictions
                </a>
            </div>
        @else
            <div class="accordion" id="usersAccordion">
                @foreach($otherUsersSlips as $slip)
                    <div class="card user-slip-card mb-3 border-0 shadow-sm">
                        <div class="card-header bg-gradient-info p-0" id="headingUser{{ $slip->id }}">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left text-dark d-flex justify-content-between align-items-center"
                                        type="button"
                                        data-toggle="collapse"
                                        data-target="#collapseUser{{ $slip->id }}"
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                        aria-controls="collapseUser{{ $slip->id }}">
                                    <div>
                                        <i class="fas fa-user-circle mr-2"></i>
                                        <strong>{{ $slip->user->name }}</strong>
                                        <small class="d-block d-sm-inline ml-sm-2 text-muted">
                                            ({{ $slip->predictions->count() }} prediction{{ $slip->predictions->count() !== 1 ? 's' : '' }})
                                        </small>
                                    </div>
                                    <div class="slip-tools text-right">
                                        @if($slip->status === 'settled' && !is_null($slip->total_score))
                                            <span class="badge badge-light mr-2">
                                                <i class="fas fa-star mr-1"></i>Score: {{ $slip->total_score }}
                                            </span>
                                        @endif
                                        <span class="badge
                                            @switch($slip->status)
                                                @case('open') badge-warning @break
                                                @case('processing') badge-info @break
                                                @case('settled') badge-success @break
                                                @default badge-secondary @break
                                            @endswitch">
                                            {{ ucfirst($slip->status) }}
                                        </span>
                                        <i class="fas fa-chevron-down ml-2 toggle-icon"></i>
                                    </div>
                                </button>
                            </h2>
                        </div>

                        <div id="collapseUser{{ $slip->id }}"
                             class="collapse {{ $loop->first ? 'show' : '' }}"
                             aria-labelledby="headingUser{{ $slip->id }}"
                             data-parent="#usersAccordion">
                            <div class="card-body p-0">
                                @if($slip->predictions->isNotEmpty())
                                    {{-- Desktop Table --}}
                                    <div class="d-none d-md-block">
                                        <table class="table table-striped table-sm mb-0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Match</th>
                                                    <th>Prediction</th>
                                                    <th>Actual Outcome</th>
                                                    <th class="text-center">Points</th>
                                                    <th class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($slip->predictions->sortBy('match_utc_date_time') as $prediction)
                                                    <tr>
                                                        <td>
                                                            <i class="fas fa-futbol text-muted mr-2"></i>
                                                            {{ $prediction->home_team_name }} vs {{ $prediction->away_team_name }}
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-primary">
                                                                @switch($prediction->predicted_outcome)
                                                                    @case('home_win')
                                                                        {{ $prediction->home_team_name }} Win
                                                                        @break
                                                                    @case('away_win')
                                                                        {{ $prediction->away_team_name }} Win
                                                                        @break
                                                                    @case('draw')
                                                                        Draw
                                                                        @break
                                                                @endswitch
                                                            </span>
                                                            @if($prediction->is_double_points)
                                                                <span class="badge badge-warning ml-1">
                                                                    <i class="fas fa-star mr-1"></i>2x Points
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($prediction->actual_outcome)
                                                                @switch($prediction->actual_outcome)
                                                                    @case('home_win')
                                                                        {{ $prediction->home_team_name }} Win
                                                                        @break
                                                                    @case('away_win')
                                                                        {{ $prediction->away_team_name }} Win
                                                                        @break
                                                                    @case('draw')
                                                                        Draw
                                                                        @break
                                                                @endswitch
                                                            @else
                                                                <span class="text-muted">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge badge-{{ $prediction->points_awarded > 0 ? 'success' : 'secondary' }}">
                                                                {{ $prediction->points_awarded }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($prediction->actual_outcome)
                                                                @if($prediction->predicted_outcome === $prediction->actual_outcome)
                                                                    <i class="fas fa-check-circle text-success" title="Correct"></i>
                                                                @else
                                                                    <i class="fas fa-times-circle text-danger" title="Incorrect"></i>
                                                                @endif
                                                            @else
                                                                <i class="fas fa-hourglass-half text-muted" title="Pending"></i>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Mobile View --}}
                                    <div class="d-md-none">
                                        @foreach($slip->predictions->sortBy('match_utc_date_time') as $prediction)
                                            <div class="prediction-card p-3 border-bottom">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div class="match-info">
                                                        <i class="fas fa-futbol text-muted mr-2"></i>
                                                        <strong>{{ $prediction->home_team_name }}</strong> vs <strong>{{ $prediction->away_team_name }}</strong>
                                                    </div>
                                                    <div>
                                                        @if($prediction->actual_outcome)
                                                            @if($prediction->predicted_outcome === $prediction->actual_outcome)
                                                                <i class="fas fa-check-circle text-success fa-lg"></i>
                                                            @else
                                                                <i class="fas fa-times-circle text-danger fa-lg"></i>
                                                            @endif
                                                        @else
                                                            <i class="fas fa-hourglass-half text-muted fa-lg"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="prediction-details">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <small class="text-muted d-block">Prediction</small>
                                                            <span class="badge badge-primary">
                                                                @switch($prediction->predicted_outcome)
                                                                    @case('home_win')
                                                                        {{ $prediction->home_team_name }} Win
                                                                        @break
                                                                    @case('away_win')
                                                                        {{ $prediction->away_team_name }} Win
                                                                        @break
                                                                    @case('draw')
                                                                        Draw
                                                                        @break
                                                                @endswitch
                                                            </span>
                                                            @if($prediction->is_double_points)
                                                                <span class="badge badge-warning ml-1">2x</span>
                                                            @endif
                                                        </div>
                                                        <div class="col-6">
                                                            <small class="text-muted d-block">Result</small>
                                                            @if($prediction->actual_outcome)
                                                                @switch($prediction->actual_outcome)
                                                                    @case('home_win')
                                                                        {{ $prediction->home_team_name }} Win
                                                                        @break
                                                                    @case('away_win')
                                                                        {{ $prediction->away_team_name }} Win
                                                                        @break
                                                                    @case('draw')
                                                                        Draw
                                                                        @break
                                                                @endswitch
                                                            @else
                                                                <span class="text-muted">Pending</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="mt-2">
                                                        <span class="badge badge-{{ $prediction->points_awarded > 0 ? 'success' : 'secondary' }}">
                                                            Points: {{ $prediction->points_awarded }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-3 text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>No predictions available.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@stop

@section('css')
<style>
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }
    .user-slip-card {
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .user-slip-card .card-header button {
        padding: 1rem;
        text-decoration: none;
    }
    .user-slip-card .card-header button:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    .user-slip-card .card-header button:focus {
        box-shadow: none;
        outline: none;
    }
    .toggle-icon {
        transition: transform 0.3s ease;
    }
    .user-slip-card .card-header button[aria-expanded="true"] .toggle-icon {
        transform: rotate(180deg);
    }
    .prediction-card {
        background-color: #f8f9fa;
    }
    .prediction-card:last-child {
        border-bottom: none !important;
    }
    .slip-tools {
        white-space: nowrap;
    }
    @media (max-width: 576px) {
        .slip-tools {
            font-size: 0.875rem;
        }
    }
</style>
@stop

@section('js')
<script>
    // Smooth accordion animations
    $('.collapse').on('show.bs.collapse', function() {
        $(this).parent().find('.toggle-icon').addClass('rotate');
    });

    $('.collapse').on('hide.bs.collapse', function() {
        $(this).parent().find('.toggle-icon').removeClass('rotate');
    });
</script>
@stop
