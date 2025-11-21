{{-- resources/views/matakuliah.blade.php --}}
@extends('layout.main-dashboard')

@section('content')
<h1 class="mb-4">Ruang kelas</h1>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th scope="col" style="width: 15%;">ruang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ruang as $rg)
            <tr>
                <td>{{ $rg['ruang'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Tidak ada ruang kuliah yang terdaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection