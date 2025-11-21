{{-- resources/views/jam_kuliah.blade.php --}}
@extends('layout.main-dashboard')

@section('content')
<h1 class="mb-4">Jam Kuliah</h1>

{{-- Tabel Jam Kuliah --}}
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th scope="col" style="width: 15%;">Hari</th>
                <th scope="col" style="width: 20%;">Mulai</th>
                <th scope="col" style="width: 20%;">Selesai</th>
                <th scope="col">Kelas / Ruang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jamKuliah as $item)
            <tr>
                <td>{{ $item['hari'] }}</td>
                <td>{{ $item['mulai'] }}</td>
                <td>{{ $item['selesai'] }}</td>
                <td>{{ $item['kelas'] }} / {{ $item['ruang'] }}</td>
            </tr>
            @empty
            <tr></tr>
            <td colspan="4" class="text-center">Tidak ada jam kuliah yang terdaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection