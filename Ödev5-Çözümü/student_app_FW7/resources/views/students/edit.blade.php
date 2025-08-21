<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { background-color: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
        h1 { text-align: center; color: #333; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="date"] { width: calc(100% - 22px); padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { padding: 10px 15px; border-radius: 4px; border: none; cursor: pointer; font-size: 1em; }
        .submit-btn { background-color: #007bff; color: white; }
        .back-btn { background-color: #6c757d; color: white; margin-left: 10px; }
        .error-message { color: #dc3545; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>

        @if ($errors->any())
            <div class="alert" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.update', $student->sid) }}" method="POST">
            @csrf
            @method('PUT') {{-- Use PUT method for update --}}
            <div class="form-group">
                <label for="fname">First Name:</label>
                <input type="text" id="fname" name="fname" value="{{ old('fname', $student->fname) }}" required>
                @error('fname')<div class="error-message">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="lname">Last Name:</label>
                <input type="text" id="lname" name="lname" value="{{ old('lname', $student->lname) }}" required>
                @error('lname')<div class="error-message">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="birthplace">Birthplace:</label>
                <input type="text" id="birthplace" name="birthplace" value="{{ old('birthplace', $student->birthplace) }}" required>
                @error('birthplace')<div class="error-message">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="birthDate">Birth Date:</label>
                <input type="date" id="birthDate" name="birthDate" value="{{ old('birthDate', $student->birthDate) }}" required>
                @error('birthDate')<div class="error-message">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="submit-btn">Update Student</button>
            <a href="{{ route('students.index') }}" class="back-btn actions">Back to List</a>
        </form>
    </div>
</body>
</html>