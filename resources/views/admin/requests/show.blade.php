@extends('layouts.admin')

@section('title', 'Review Request | SARS')

@section('content')
    <a href="{{ route('admin.requests.index') }}" class="link back-link">&larr; Back to requests</a>

    <h1 class="page-title">Review Request #{{ $reviewRequest->id }}</h1>

    <div class="card">
        <div class="card__header">
            <h2>{{ $reviewRequest->subject_reference_code }}</h2>
            <span class="badge badge-{{ strtolower($reviewRequest->status) }}">{{ $reviewRequest->status }}</span>
        </div>

        <dl class="details">
            <div>
                <dt>Student</dt>
                <dd>{{ $reviewRequest->user?->name ?? 'Unknown' }}
                    @if ($reviewRequest->user?->email)
                        <span class="muted">({{ $reviewRequest->user->email }})</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt>Review category</dt>
                <dd>{{ $reviewRequest->reviewCategory?->category_name ?? '-' }}</dd>
            </div>
            <div>
                <dt>Submitted</dt>
                <dd>{{ $reviewRequest->created_at?->format('d M Y, h:i A') }}</dd>
            </div>
            <div class="details__wide">
                <dt>Justification</dt>
                <dd class="justification">{{ $reviewRequest->justification }}</dd>
            </div>
        </dl>
    </div>

    @if ($reviewRequest->status === 'Pending')
        <div class="card">
            <h2 class="card__title">Your decision</h2>

            <form method="POST" action="{{ route('admin.requests.decide', $reviewRequest) }}" id="decisionForm" novalidate>
                @csrf

                <div class="form-group">
                    <label for="decision_remarks" class="label">Remarks <span class="muted">(required when rejecting)</span></label>
                    <textarea id="decision_remarks" name="decision_remarks" rows="4" maxlength="1000"
                              class="textarea @error('decision_remarks') has-error @enderror"
                              placeholder="Write the reason for your decision">{{ old('decision_remarks') }}</textarea>
                    @error('decision_remarks')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                    @error('decision')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" name="decision" value="approve" class="btn btn-inline btn-success"
                            onclick="return confirm('Approve this request?');">Approve</button>
                    <button type="submit" name="decision" value="reject" class="btn btn-inline btn-danger"
                            onclick="return confirm('Reject this request?');">Reject</button>
                </div>
            </form>
        </div>
    @else
        <div class="card">
            <h2 class="card__title">Decision recorded</h2>
            <dl class="details">
                <div>
                    <dt>Decision</dt>
                    <dd>{{ $reviewRequest->status }}</dd>
                </div>
                <div>
                    <dt>Decided on</dt>
                    <dd>{{ $reviewRequest->decided_at ? \Illuminate\Support\Carbon::parse($reviewRequest->decided_at)->format('d M Y, h:i A') : '-' }}</dd>
                </div>
                <div class="details__wide">
                    <dt>Remarks</dt>
                    <dd class="justification">{{ $reviewRequest->decision_remarks ?: 'No remarks.' }}</dd>
                </div>
            </dl>
            <p class="muted">This request has been decided and can no longer be changed.</p>
        </div>
    @endif
@endsection
