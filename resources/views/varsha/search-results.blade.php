@extends('varsha.layouts.app')

@section('title', 'Search Results | Varsha Fashion')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h4 class="fw-bold">Search Results for "{{ $query }}"</h4>
        @if($results->isEmpty())
            <p class="mb-0 text-muted">No results found matching your query.</p>
        @else
            <p class="mb-0 text-muted">Found matches across the application.</p>
        @endif
    </div>
</div>

@if($results->isNotEmpty())
    <div class="row">
        <div class="col-12">
            @foreach($results as $groupName => $items)
                <div class="card mb-4">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0">{{ $groupName }}</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Details</th>
                                        <th>Additional Info</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item['title'] }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $item['subtitle'] }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="row">
        <div class="col-12 text-center py-5">
            <i class="bx bx-search fs-1 text-muted mb-3"></i>
            <h5>We couldn't find anything matching "{{ $query }}"</h5>
            <p class="text-muted">Try using different keywords or checking for typos.</p>
            <a href="{{ route('varsha.dashboard') }}" class="btn btn-primary mt-3">Back to Home</a>
        </div>
    </div>
@endif

@endsection
