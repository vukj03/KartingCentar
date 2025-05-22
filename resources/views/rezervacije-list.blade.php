@section('title', 'Lista rezervacija | Cunha')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista rezervacija
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-4">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ime</th>
                    <th>Email</th>
                    <th>Datum</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rezervacije as $rez)
                    <tr>
                        <td>{{ $rez->id }}</td>
                        <td>{{ $rez->name }}</td>
                        <td>{{ $rez->email }}</td>
                        <td>{{ $rez->reservation_date }}</td>
                        <td>
                            <a href="{{ route('rezervacije.edit', $rez->id) }}" class="btn btn-sm btn-primary">Izmeni</a>
                            <form action="{{ route('rezervacije.destroy', $rez->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Da li si siguran?')">Obriši</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
