@extends('layout')

@section('content')
<div class="container py-4">
    <h2>Accounts</h2>

    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Active</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accounts as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->first_name }} {{ $a->last_name }}</td>
                    <td>{{ $a->email_address }}</td>
                    <td>{{ $a->is_active ? 'Yes' : 'No' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection