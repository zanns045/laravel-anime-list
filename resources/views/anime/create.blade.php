@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Anime</h2>

    <form action="{{ route('anime.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Anime</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <div class="row">
                @foreach ($genres as $genre)
                    <div class="col-4">
                        <label>
                            <input type="checkbox" name="genre[]" value="{{ $genre }}">
                            {{ $genre }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Episode</label>
            <input type="number" name="jumlah_episode" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Rilis</label>
            <select name="tahun_rilis" class="form-control">
                @for ($i = date('Y'); $i >= 1980; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('anime.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
