{{-- resources/views/matakuliah.blade.php --}}
@extends('layout.main-dashboard')

@section('content')
<h1 class="mb-4">Semester</h1>

{{-- Tabel Daftar Mata Kuliah --}}
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th scope="col" style="width: 15%;">Semester</th>
            </tr>
        </thead>
        <tbody>
            @forelse($semester as $ss)
            <tr>
                <td>{{ $ss['semester'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Tidak ada mata kuliah yang terdaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection