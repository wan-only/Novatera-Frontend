@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">Program Studi</h1>

    {{-- Tabel Daftar Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">Jurusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programstudi as $ps)
                    <tr>
                        <td>{{ $ps['jurusan'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada jurusan yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
