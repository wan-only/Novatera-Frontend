@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">User</h1>

    {{-- Tabel Daftar Mata Kuliah --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">Username</th>
                    <th scope="col" style="width: 15%;">email</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user as $us)
                    <tr>
                        <td>{{ $us['username'] }}</td>
                        <td>{{ $us['email'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada user yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
