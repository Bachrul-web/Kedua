<x-app-layout>
  <a href="{{ route('pkk.data.create') }}" class="btn btn-primary">+ Tambah</a>
  <table class="table mt-3">
    <thead><tr>
      <th>Bulan</th><th>Ibu Hamil</th><th>Lansia</th><th>Balita</th><th>Remaja</th><th>Pengelolaan Sampah</th><th>UMKM</th><th>Aksi</th>
    </tr></thead>
    <tbody>
    @foreach($data as $d)
      <tr>
        <td>{{ $d->bulan }}</td>
        <td>{{ $d->ibu_hamil }}</td>
        <td>{{ $d->lansia }}</td>
        <td>{{ $d->balita }}</td>
        <td>{{ $d->remaja }}</td>
        <td>{{ $d->pengelolaan_sampah }}</td>
        <td>{{ $d->umkm }}</td>
        <td>
          <a href="{{ route('pkk.data.edit',$d) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('pkk.data.destroy',$d) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</x-app-layout>