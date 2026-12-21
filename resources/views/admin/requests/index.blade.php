@extends('layouts.admin')

@section('title', 'Review Requests | SARS')

@section('content')
    <h1 class="page-title">Academic Review Requests</h1>
    <p class="page-subtitle">Examine each request and record your decision.</p>

    <div class="tabs">
        @foreach (['Pending', 'Approved', 'Rejected', 'All'] as $tab)
            <a href="{{ route('admin.requests.index', ['status' => $tab]) }}"
               class="tabs__item {{ $status === $tab ? 'is-active' : '' }}">
                {{ $tab }}
                @if ($tab !== 'All')
                    <span class="tabs__count">{{ $counts[$tab] ?? 0 }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="card">
        @if ($requests->isEmpty())
            <p class="empty">No {{ $status === 'All' ? '' : strtolower($status) . ' ' }}requests to show.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Subject / reference code</th>
                            <th>Category</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->user?->name ?? 'Unknown' }}</td>
                                <td>{{ $item->subject_reference_code }}</td>
                                <td>{{ $item->reviewCategory?->category_name ?? '-' }}</td>
                                <td>{{ $item->created_at?->format('d M Y') }}</td>
                                <td><span class="badge badge-{{ strtolower($item->status) }}">{{ $item->status }}</span></td>
                                <td>
                                    <a class="link" href="{{ route('admin.requests.show', $item) }}">
                                        {{ $item->status === 'Pending' ? 'Review' : 'View' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
