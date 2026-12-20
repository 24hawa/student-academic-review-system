
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Academic Review Request</title>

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
            max-width: 750px;
            margin: auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(60, 30, 100, 0.10);
        }

        .header {
            background: linear-gradient(135deg, #7541c8, #5124a5);
            color: white;
            padding: 35px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .form-container {
            padding: 35px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #29243a;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d9d4e2;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #7040bd;
            box-shadow: 0 0 0 3px rgba(112, 64, 189, 0.1);
        }

        textarea {
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #5d2eae;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #48208f;
        }

        .note {
            background: #f5f0ff;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            color: #62419b;
            margin-bottom: 23px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header, .form-container {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Student Academic Review System</h1>
        <p>Submit your academic review request easily.</p>
    </div>

    <div class="form-container">

        <h2 style="margin-bottom: 10px; color: #29243a;">
            Add Academic Review Request
        </h2>

        <p style="color: #777; font-size: 14px; margin-bottom: 25px;">
            Please complete all the information below.
        </p>

        <div class="note">
            Your request will be submitted with Pending status
            until it has been reviewed by the administrator.
        </div>

        <form method="POST" action="{{ route('academic-review.store') }}">
            @csrf

            <div class="form-group">
                <label for="subject_reference_code">
                    Subject / Reference Code
                </label>

                <input
                    type="text"
                    id="subject_reference_code"
                    name="subject_reference_code"
                    placeholder="e.g. CSC1013"
                    value="{{ old('subject_reference_code') }}"
                    maxlength="100"
                    required
                >

                @error('subject_reference_code')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="review_category_id">
                    Review Category
                </label>

                <select
                    id="review_category_id"
                    name="review_category_id"
                    required
                >
                    <option value="">Select a review category</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('review_category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->category_name }}
                        </option>
                    @endforeach

                </select>

                @error('review_category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="justification">
                    Justification
                </label>

                <textarea
                    id="justification"
                    name="justification"
                    rows="6"
                    maxlength="2000"
                    placeholder="Explain why you are requesting an academic review..."
                    required
                >{{ old('justification') }}</textarea>

                @error('justification')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="submit-btn">
                Submit Request
            </button>

        </form>

    </div>

</div>

</body>
</html>
