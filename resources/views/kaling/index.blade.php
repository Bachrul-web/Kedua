<x-app-layout>
  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <a href="{{ route('kaling.data.create') }}" class="btn btn-primary">+ Entri Baru</a>
      <div class="mt-4 bg-white shadow rounded-lg p-4">
        <table class="table-auto w-full text-sm">
          <thead>
            <tr class="border-b">
              <th>Periode</th><th>Penduduk</th><th>KK</th><th>L</th><th>P</th><th>Meninggal</th><th>Disabilitas</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          @foreach($rows as $d)
            <tr class="border-b">
              <td>{{ $d->periode }}</td>
              <td>{{ $d->penduduk }}</td>
              <td>{{ $d->kk }}</td>
              <td>{{ $d->laki }}</td>
              <td>{{ $d->perempuan }}</td>
              <td>{{ $d->meninggal }}</td>
              <td>{{ $d->disabilitas }}</td>
              <td>
                <a href="{{ route('kaling.data.edit',$d) }}" class="text-indigo-600">Edit</a>
                <form class="inline" action="{{ route('kaling.data.destroy',$d) }}" method="POST"
                      onsubmit="return confirm('Hapus?')">
                      @csrf @method('DELETE')
                      <button class="text-red-600 ml-2">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-app-layout>