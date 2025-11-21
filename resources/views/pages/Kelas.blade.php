@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">Program Studi</h1>

    {{-- Tabel Daftar Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">Kelas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $kl)
                    <tr>
                        <td>{{ $kl['kelas'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada kelas yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
