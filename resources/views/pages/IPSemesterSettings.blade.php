@extends('layout.main-dashboard')

@section('content')
    <h1 class="mb-4">IPsetting</h1>

    {{-- IP setting --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 15%;">from sign</th>
                    <th scope="col" style="width: 15%;">to sign</th>
                    <th scope="col" style="width: 15%;">min value</th>
                    <th scope="col" style="width: 15%;">max value</th>
                    <th scope="col" style="width: 15%;">max sks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ipsetting as $is)
                    <tr>
                        <td>{{ $is['from sign'] }}</td>
                        <td>{{ $is['to sign'] }}</td>
                        <td>{{ $is['min value'] }}</td>
                        <td>{{ $is['max value'] }}</td>
                        <td>{{ $is['max sks'] }}</td>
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
