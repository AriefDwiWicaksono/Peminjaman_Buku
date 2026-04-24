<h3>Laporan Data User</h3>
<p>Tanggal Export: {{ date('d-m-Y') }}</p>

<table border="1">
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>No Telepon</th>
            <th>Role</th>
            <th>Foto</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->username }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->no_tlpn }}</td>
            <td>{{ $u->role }}</td>
            <td>
                @if($u->image)
                    {{ asset('uploads/users/'.$u->image) }}
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>