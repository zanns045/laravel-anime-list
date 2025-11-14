@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="/css/index.css">

<div class="container mt-5 futuristic-card">

    <h2 class="title-glow mb-4 text-center">Daftar Anime</h2>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('anime.create') }}" class="btn-add">+ Tambah Anime</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-dark table-striped table-hover futuristic-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Genre</th>
                    <th>Episode</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($anime as $a)
                    <tr>
                        <td>{{ $a->nama }}</td>
                        <td>{{ $a->genre }}</td>
                        <td>{{ $a->jumlah_episode }}</td>
                        <td>{{ $a->tahun_rilis }}</td>
                        <td>
                            <a href="{{ route('anime.edit', $a->id) }}" class="btn-edit">Edit</a>

                            <button class="btn-delete"
                                onclick="showDeletePopup({{ $a->id }}, '{{ $a->nama }}')">
                                Hapus
                            </button>

                            <form id="delete-form-{{ $a->id }}"
                                  action="{{ route('anime.destroy', $a->id) }}"
                                  method="POST"
                                  style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Popup Delete --}}
<div id="delete-popup" class="popup-overlay">
    <div class="popup-box">
        <h3>Konfirmasi Hapus</h3>
        <p id="popup-text"></p>

        <div class="mt-4">
            <button class="btn-cancel" onclick="closePopup()">Batal</button>
            <button id="confirm-delete-btn" class="btn-confirm">Hapus</button>
        </div>
    </div>
</div>

<script>
    let deleteTarget = null;

    function showDeletePopup(id, nama) {
        deleteTarget = id;
        document.getElementById("popup-text").innerHTML =
            `Yakin ingin menghapus <b>${nama}</b>?<br><small>Tindakan ini tidak bisa dibatalkan.</small>`;

        document.getElementById("delete-popup").style.display = "flex";
    }

    function closePopup() {
        document.getElementById("delete-popup").style.display = "none";
    }

    document.getElementById("confirm-delete-btn").onclick = function () {
        if (deleteTarget) {
            document.getElementById("delete-form-" + deleteTarget).submit();
        }
    };
</script>

@endsection
