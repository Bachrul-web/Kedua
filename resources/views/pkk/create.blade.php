<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pkk</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="mb-4">
        <a href="{{ route('pkk.data.create') }}" class="btn btn-primary">+ Tambah</a>
      </div>

      <div class="overflow-x-auto bg-white shadow-sm rounded-lg">
        <table class="table table-striped w-full">
          <thead>
            <tr>
              <th>Bulan</th>
              <th>Ibu Hamil</th>
              <th>Lansia</th>
              <th>Balita</th>
              <th>Remaja</th>
              <th>Pengelolaan Sampah</th>
              <th>UMKM</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($data as $d)
              <tr>
                <td>{{ $d->bulan }}</td>
                <td>{{ $d->ibu_hamil }}</td>
                <td>{{ $d->lansia }}</td>
                <td>{{ $d->balita }}</td>
                <td>{{ $d->remaja }}</td>
                <td>{{ $d->pengelolaan_sampah }}</td>
                <td>{{ $d->umkm }}</td>
                <td>
                  <a href="{{ route('pkk.data.edit', $d->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('pkk.data.destroy', $d->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-4">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if(method_exists($data, 'links'))
        <div class="mt-4">
          {{ $data->links() }}
        </div>
      @endif
    </div>
  </div>
</x-app-layout>