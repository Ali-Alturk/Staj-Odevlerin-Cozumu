<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List (Framework7)</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .container { background-color: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); text-align: center; width: 90%; max-width: 800px; }
        h1 { color: #333; margin-bottom: 30px; font-size: 2em; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; white-space: nowrap; }
        th { background-color: #f2f2f2; color: #333; cursor: pointer; }
        input[type="text"], input[type="date"] { padding: 8px; margin: 0; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box; height: 38px; }
        .add-form-row td { padding: 8px 12px; }
        button { padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; box-sizing: border-box; height: 38px; font-size: medium; }
        .add-btn { background-color: #28a745; }
        .search-btn { background-color: #007bff; }
        .clear-btn { background-color: #6c757d; }
        .delete-btn { background-color: #dc3545; color: white; }
        .edit-btn { background-color: #ffc107; color: #333; }
        .pagination { margin-top: 20px; text-align: center; }
        .pagination a, .pagination span { display: inline-block; padding: 8px 12px; margin: 0 4px; border: 1px solid #ddd; text-decoration: none; color: black; border-radius: 4px; }
        .pagination span.current { background-color: grey; color: white; border-color: black; }
        .pagination a:hover { background-color: lightgrey; }
        .search-buttons-container { display: flex; gap: 10px; width: 100%; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Students List (Framework7)</h1>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th><a href="{{ route('students.index', ['sort_by' => 'sid', 'sort_order' => ($sortBy === 'sid' && $sortOrder === 'asc' ? 'desc' : 'asc'), 'search_fname' => $searchFname, 'search_lname' => $searchLname, 'search_birthplace' => $searchBirthplace, 'search_birthDate' => $searchBirthDate]) }}">No</a></th>
                    <th><a href="{{ route('students.index', ['sort_by' => 'fname', 'sort_order' => ($sortBy === 'fname' && $sortOrder === 'asc' ? 'desc' : 'asc'), 'search_fname' => $searchFname, 'search_lname' => $searchLname, 'search_birthplace' => $searchBirthplace, 'search_birthDate' => $searchBirthDate]) }}">Ad</a></th>
                    <th><a href="{{ route('students.index', ['sort_by' => 'lname', 'sort_order' => ($sortBy === 'lname' && $sortOrder === 'asc' ? 'desc' : 'asc'), 'search_fname' => $searchFname, 'search_lname' => $searchLname, 'search_birthplace' => $searchBirthplace, 'search_birthDate' => $searchBirthDate]) }}">Soyad</a></th>
                    <th><a href="{{ route('students.index', ['sort_by' => 'birthplace', 'sort_order' => ($sortBy === 'birthplace' && $sortOrder === 'asc' ? 'desc' : 'asc'), 'search_fname' => $searchFname, 'search_lname' => $searchLname, 'search_birthplace' => $searchBirthplace, 'search_birthDate' => $searchBirthDate]) }}">Doğum yeri</a></th>
                    <th><a href="{{ route('students.index', ['sort_by' => 'birthDate', 'sort_order' => ($sortBy === 'birthDate' && $sortOrder === 'asc' ? 'desc' : 'asc'), 'search_fname' => $searchFname, 'search_lname' => $searchLname, 'search_birthplace' => $searchBirthplace, 'search_birthDate' => $searchBirthDate]) }}">Doğum tarihi</a></th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="add-form-row">
                    <td></td>
                    <form action="{{ route('students.index') }}" method="GET">
                        <td><input type="text" name="search_fname" placeholder="Ad" value="{{ $searchFname }}"></td>
                        <td><input type="text" name="search_lname" placeholder="Soyad" value="{{ $searchLname }}"></td>
                        <td><input type="text" name="search_birthplace" placeholder="Doğum yeri" value="{{ $searchBirthplace }}"></td>
                        <td><input type="date" name="search_birthDate" value="{{ $searchBirthDate }}"></td>
                        <td colspan="2">
                            <div class="search-buttons-container">
                                <button type="submit" class="search-btn">ARA</button>
                                <a href="{{ route('students.index') }}" class="clear-btn" style="padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; box-sizing: border-box; height: 38px; text-decoration: none; text-align: center;">TEMİZLE</a>
                            </div>
                        </td>
                    </form>
                </tr>
                <tr class="add-form-row">
                    <td></td>
                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf
                        <td><input type="text" name="fname" placeholder="Ad" required></td>
                        <td><input type="text" name="lname" placeholder="Soyad" required></td>
                        <td><input type="text" name="birthplace" placeholder="Doğum yeri" required></td>
                        <td><input type="date" name="birthDate" required></td>
                        <td colspan="2">
                            <div class="search-buttons-container">
                                <button type="submit" class="add-btn">OLUŞTUR</button>
                                <a href="{{ route('students.index') }}" class="clear-btn" style="padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; box-sizing: border-box; height: 38px; text-decoration: none; text-align: center;">TEMİZLE</a>
                            </div>
                        </td>
                    </form>
                </tr>

                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->sid }}</td>
                        <td>{{ $student->fname }}</td>
                        <td>{{ $student->lname }}</td>
                        <td>{{ $student->birthplace }}</td>
                        <td>{{ $student->birthDate }}</td>
                        <td colspan="2" >
                            <div style="display: flex; gap: 10px;">
                                <a href="{{ route('students.edit', $student->sid) }}" class="edit-btn" style="padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; box-sizing: border-box; height: 38px; text-decoration: none; color: black; text-align: center;">GÜNCELLE</a>
                                <form action="{{ route('students.destroy', $student->sid) }}" method="POST" style="display:inline; flex-grow: 1;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?')">SİL</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $students->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
</body>
</html>