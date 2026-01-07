@extends('layouts.admin')

@section('title','Admin Afsan - Artikel')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Artikel</h1>
            <p class="text-sm text-slate-300 mt-1">
                Kelola artikel & edukasi yang akan ditampilkan ke user.
            </p>
        </div>

        <a href="{{ route('admin.articles.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Artikel
        </a>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Card Table --}}
    <div class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm table-fixed">
                <thead class="bg-white/5">
                    <tr class="text-slate-200">
                        <th class="px-6 py-4 text-left font-semibold w-16">No</th>

                        {{-- Biar judul + excerpt kepakai lebar --}}
                        <th class="px-6 py-4 text-left font-semibold w-[52%]">Judul</th>

                        <th class="px-6 py-4 text-left font-semibold w-32">Status</th>
                        <th class="px-6 py-4 text-left font-semibold w-48">Dibuat</th>

                        {{-- Aksi jangan terlalu lebar --}}
                        <th class="px-6 py-4 text-right font-semibold w-64">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    @forelse($articles as $index => $article)
                        <tr class="text-slate-100 hover:bg-white/5 transition align-top">
                            <td class="px-6 py-4">
                                {{ $articles->firstItem() ? $articles->firstItem() + $index : $article->id }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-100">
                                    {{ $article->title }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1 break-words">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full
                                            border border-emerald-500/30
                                            bg-emerald-500/10
                                            px-3 py-1 text-xs font-medium text-emerald-300">
                                    Aktif
                                </span>
                            </td>


                            <td class="px-6 py-4 text-slate-300">
                                {{ optional($article->created_at)->format('Y-m-d H:i') }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.articles.show', $article) }}"
                                       class="px-4 py-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white">
                                        Edit
                                    </a>

                                    {{-- Delete (SweetAlert) --}}
                                    <form action="{{ route('admin.articles.destroy', $article) }}"
                                          method="POST"
                                          class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-title="{{ $article->title }}"
                                                class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-300">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($articles->hasPages())
            <div class="px-6 py-4 border-t border-white/10 bg-white/5">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const title = btn?.dataset?.title ?? 'artikel ini';

            Swal.fire({
                title: 'Yakin hapus?',
                text: `Artikel "${title}" akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
