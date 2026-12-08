@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    <h3>Tambah Tugas Baru</h3>
    {{-- BUG 4: Form POST lupa menyertakan @csrf dan salah atribut name="judul" (seharusnya name="title") --}}
    <form action="{{ route('tasks.store') }}" method="POST" style="margin-bottom: 2rem;">
        <div class="form-group">
            <label for="title">Judul Tugas</label>
            <input type="text" id="title" name="judul" placeholder="Contoh: Belajar Laravel 13" required>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="2" placeholder="Detail tugas..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Tugas</button>
    </form>

    <h3>Daftar Tugas Anda</h3>
    @forelse($tasks as $task)
        <div class="task-item">
            <div>
                <div class="{{ $task->is_completed ? 'completed' : '' }}" style="font-weight: 600;">
                    {{ $task->title }}
                </div>
                @if($task->description)
                    <div style="font-size: 0.9rem; color: #475569;">{{ $task->description }}</div>
                @endif
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="toggle_status" value="1">
                    <button type="submit" class="btn btn-secondary">
                        {{ $task->is_completed ? 'Batal Selesai' : 'Tandai Selesai' }}
                    </button>
                </form>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p style="color: #64748b;">Belum ada tugas. Silakan tambahkan tugas baru.</p>
    @endforelse
@endsection
