@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Kaling</div>

                <div class="card-body">
                    <form action="{{ route('kaling.data.update', $record->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="periode">Periode</label>
                            <input type="text" class="form-control @error('periode') is-invalid @enderror" 
                                   id="periode" name="periode" value="{{ old('periode', $record->periode) }}" required>
                            @error('periode')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="penduduk">Penduduk</label>
                            <input type="number" class="form-control @error('penduduk') is-invalid @enderror" 
                                   id="penduduk" name="penduduk" value="{{ old('penduduk', $record->penduduk) }}" required>
                            @error('penduduk')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Add remaining fields similarly -->

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('kaling.data.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection