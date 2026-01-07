@extends('layouts.admin')

@section('title','Admin Afsan - Kelola Order')

@section('content')
<div class="space-y-6">

    {{-- Header + Search --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-100">Manajemen Order</h1>
            <p class="text-sm text-slate-400">Pantau order user, status, dan detail pembayaran.</p>
        </div>

        <form method="GET" class="flex gap-2">
            {{-- pertahankan status saat search --}}
            <input type="hidden" name="status" value="{{ $status ?? request('status', 'all') }}">

            <input
                type="text"
                name="q"
                value="{{ $q ?? request('q') }}"
                placeholder="Cari: ID / nama / email / VA / telp"
                class="w-72 bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100 placeholder:text-slate-500"
            >
            <button class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">
                Cari
            </button>
        </form>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="bg-emerald-900/40 text-emerald-200 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-900/40 text-red-200 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabs Status (HANYA SATU BLOK) --}}
    @php
        $activeStatus = $status ?? request('status', 'all');

        $tabs = [
            'all' => 'Semua',
            'pending' => 'Pending',
            'paid' => 'Paid',
            'expired' => 'Expired',
        ];
    @endphp

    <div class="flex flex-wrap items-center gap-2">
        @foreach($tabs as $key => $label)
            @php
                $isActive = $activeStatus === $key;
                $badge = $counts[$key] ?? 0;

                $tabUrl = route('admin.orders.index', array_filter([
                    'status' => $key,
                    'q' => $q ?? request('q'),
                ]));
            @endphp

            <a href="{{ $tabUrl }}"
               class="px-3 py-2 rounded-lg border text-sm
                    {{ $isActive
                        ? 'bg-emerald-600/20 border-emerald-600 text-emerald-200'
                        : 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700/40'
                    }}">
                <span class="font-medium">{{ $label }}</span>
                <span class="ml-2 text-xs px-2 py-0.5 rounded-full
                    {{ $isActive ? 'bg-emerald-600/30 text-emerald-200' : 'bg-slate-700 text-slate-200' }}">
                    {{ $badge }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-slate-800 rounded-xl overflow-hidden">
        <table class="w-full text-sm text-slate-200">
            <thead class="text-slate-300 border-b border-slate-700">
                <tr>
                    <th class="text-left p-4">Order</th>
                    <th class="text-left p-4">User</th>
                    <th class="text-center p-4">Total</th>
                    <th class="text-center p-4">Status</th>
                    <th class="text-center p-4">Expired</th>
                    <th class="text-center p-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700">
                @forelse($orders as $order)
                    <tr class="border-t border-slate-700/60">
                        <td class="p-4">
                            <div class="font-semibold text-slate-100">#{{ $order->id }}</div>
                            <div class="text-xs text-slate-400">
                                {{ $order->created_at?->format('d M Y, H:i') }}
                                @if($order->payment_method)
                                    • {{ strtoupper($order->payment_method) }}
                                @endif
                                @if($order->va_number)
                                    • VA: {{ $order->va_number }}
                                @endif
                            </div>
                        </td>

                        <td class="p-4">
                            <div class="font-medium text-slate-100">
                                {{ $order->user?->name ?? '-' }}
                            </div>
                            <div class="text-xs text-slate-400">
                                {{ $order->user?->email ?? '-' }}
                            </div>
                        </td>

                        <td class="p-4 text-center font-semibold">
                            Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                        </td>

                        <td class="p-4 text-center">
                            @if($order->status === 'paid')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs
                                    bg-emerald-900/40 text-emerald-200 border border-emerald-700/40">
                                    Paid
                                </span>
                            @elseif($order->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs
                                    bg-amber-900/40 text-amber-200 border border-amber-700/40">
                                    Pending
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs
                                    bg-red-900/40 text-red-200 border border-red-700/40">
                                    Expired
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-center text-sm text-slate-300">
                            {{ $order->expired_at ? $order->expired_at->format('d M Y, H:i') : '-' }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600">
                                    Detail
                                </a>

                                @if($order->status === 'pending')
                                    <form action="{{ route('admin.orders.markPaid', $order) }}"
                                          method="POST"
                                          class="js-confirm-form"
                                          data-title="Tandai sebagai PAID?"
                                          data-text="Pastikan pembayaran sudah diterima. Status akan diubah menjadi PAID."
                                          data-confirm-text="Ya, tandai"
                                          data-icon="question">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white">
                                            Mark Paid
                                        </button>
                                    </form>
                                @endif

                                @if($order->status === 'expired')
                                    <form action="{{ route('admin.orders.destroyExpired', $order) }}"
                                          method="POST"
                                          class="js-confirm-form"
                                          data-title="Hapus order expired ini?"
                                          data-text="Data order dan item terkait akan dihapus permanen."
                                          data-confirm-text="Ya, hapus"
                                          data-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">
                            Tidak ada order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $orders->links() }}
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-confirm-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const title = form.dataset.title || 'Konfirmasi';
      const text = form.dataset.text || '';
      const icon = form.dataset.icon || 'warning';
      const confirmText = form.dataset.confirmText || 'Oke';

      Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) form.submit();
      });
    });
  });
});
</script>
@endpush
