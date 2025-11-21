@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">Jenjang pendidikan</h1>

    {{-- Tabel Daftar Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">jenjang pendidikan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenjangpendidikan as $jp)
                    <tr>
                        <td>{{ $jp['jenjang pendidikan'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada jenjang pendidikan yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
