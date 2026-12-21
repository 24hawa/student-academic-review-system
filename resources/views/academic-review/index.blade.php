<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Academic Review Requests</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f2fb;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background: linear-gradient(135deg, #7541c8, #5124a5);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 10px;
        }

        .header p {
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(60, 30, 100, 0.08);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .top-bar h2 {
            color: #29243a;
        }

        .add-btn {
            background: #5d2eae;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .add-btn:hover {
            background: #48208f;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f5f0ff;
            color: #5124a5;
        }

        td {
            color: #444;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .edit-details {
            margin-bottom: 10px;
        }

        .edit-details summary {
            color: #5124a5;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .edit-form {
            min-width: 240px;
        }

        .edit-form input,
        .edit-form select,
        .edit-form textarea {
            width: 100%;
            margin-bottom: 8px;
            padding: 8px;
            border: 1px solid #d9d4e2;
            border-radius: 6px;
            font: inherit;
        }

        .edit-form textarea {
            resize: vertical;
        }

        .edit-btn {
            background: #5d2eae;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .not-allowed {
            color: #999;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #777;
        }

        .pagination {
            margin-top: 25px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Student Academic Review System</h1>
            <p>Manage and track your academic review requests.</p>
        </div>

        <div class="content">

            <div class="top-bar">
                <h2>My Review Requests</h2>

                <a href="{{ route('academic-review.create') }}" class="add-btn">
                    + Add New Request
                </a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="add-btn" style="border:0;cursor:pointer">Logout</button>
                </form>
            </div>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    <p>Please correct the highlighted request details.</p>
                </div>
            @endif

            @if ($requests->count() > 0)

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Subject Code</th>
                                <th>Review Category</th>
                                <th>Justification</th>
                                <th>Status</th>
                                <th>Submitted Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($requests as $request)
                                <tr>
                                    <td>{{ $loop->iteration + $requests->firstItem() - 1 }}</td>

                                    <td>
                                        {{ $request->subject_reference_code }}
                                    </td>

                                    <td>
                                        {{ $request->reviewCategory->category_name }}
                                    </td>

                                    <td>
                                        {{ $request->justification }}
                                    </td>

                                    <td>
                                        <span class="status {{ strtolower($request->status) }}">
                                            {{ $request->status }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $request->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        @if ($request->status === 'Pending')
                                            @php
                                                $isEditing =
                                                    (string) old('editing_request_id') === (string) $request->id;
                                            @endphp

                                            <details class="edit-details" {{ $isEditing ? 'open' : '' }}>
                                                <summary>Edit</summary>

                                                <form action="{{ route('academic-review.update', $request->id) }}"
                                                    method="POST" class="edit-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="editing_request_id"
                                                        value="{{ $request->id }}">

                                                    <label for="subject_reference_code_{{ $request->id }}">Subject
                                                        Code</label>
                                                    <input type="text"
                                                        id="subject_reference_code_{{ $request->id }}"
                                                        name="subject_reference_code"
                                                        value="{{ $isEditing ? old('subject_reference_code') : $request->subject_reference_code }}"
                                                        maxlength="100" required>
                                                    @if ($isEditing)
                                                        @error('subject_reference_code')
                                                            <p class="error">{{ $message }}</p>
                                                        @enderror
                                                    @endif

                                                    <label for="review_category_id_{{ $request->id }}">Review
                                                        Category</label>
                                                    <select id="review_category_id_{{ $request->id }}"
                                                        name="review_category_id" required>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ (string) ($isEditing ? old('review_category_id', $request->review_category_id) : $request->review_category_id) === (string) $category->id ? 'selected' : '' }}>
                                                                {{ $category->category_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @if ($isEditing)
                                                        @error('review_category_id')
                                                            <p class="error">{{ $message }}</p>
                                                        @enderror
                                                    @endif

                                                    <label
                                                        for="justification_{{ $request->id }}">Justification</label>
                                                    <textarea id="justification_{{ $request->id }}" name="justification" rows="4" maxlength="2000" required>{{ $isEditing ? old('justification') : $request->justification }}</textarea>
                                                    @if ($isEditing)
                                                        @error('justification')
                                                            <p class="error">{{ $message }}</p>
                                                        @enderror
                                                    @endif

                                                    <button type="submit" class="edit-btn">Save Changes</button>
                                                </form>
                                            </details>

                                            <form action="{{ route('academic-review.destroy', $request->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this academic review request?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">Delete</button>
                                            </form>
                                        @else
                                            <span class="not-allowed">
                                                Not available
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="empty">
                    <h3>No Review Requests Yet</h3>

                    <p style="margin-top: 10px;">
                        You have not submitted any academic review requests.
                    </p>
                </div>

            @endif

        </div>

    </div>

</body>

</html>
