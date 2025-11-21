{{-- resources/views/matakuliah.blade.php --}}
@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">Daftar Mata Kuliah</h1>

    {{-- Tabel Daftar Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">Kode MK</th>
                    <th scope="col" style="width: 55%;">Nama Mata Kuliah</th>
                    <th scope="col" style="width: 20%; text-align:center;">SKS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matakuliah as $mk)
                    <tr>
                        <td>{{ $mk['kode'] }}</td>
                        <td>{{ $mk['mata kuliah'] }}</td>
                        <td class="text-center">{{ $mk['sks'] }}</td>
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
