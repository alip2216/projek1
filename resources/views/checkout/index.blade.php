@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">

    {{-- STEPPER --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-2 text-red-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-red-600 flex items-center justify-center">1</div>
            Alamat
        </div>
        <div class="flex-1 h-px bg-gray-300 mx-4"></div>
        <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 rounded-full border-2 border-gray-300 flex items-center justify-center">2</div>
            Keranjang
        </div>
        <div class="flex-1 h-px bg-gray-300 mx-4"></div>
        <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 rounded-full border-2 border-gray-300 flex items-center justify-center">3</div>
            Pembayaran
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="bg-white rounded-xl shadow p-6 space-y-6">
        @csrf

        <h1 class="text-xl font-bold">Alamat Pengiriman</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="font-medium">Nama Penerima</label>
                <input type="text" name="receiver_name" required
                       value="{{ old('receiver_name', $draft->receiver_name ?? '') }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="font-medium">No. HP</label>
                <input type="text" name="phone" required
                       value="{{ old('phone', $draft->phone ?? '') }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="font-medium">Alamat Lengkap</label>
            <textarea name="address_detail" rows="3" required
                      class="w-full border rounded-lg px-3 py-2"
                      placeholder="Nama jalan, nomor rumah, RT/RW">{{ old('address_detail', $draft->address ?? '') }}</textarea>
        </div>

        <div>
            <label class="font-medium mb-2 block">Tentukan Titik Lokasi</label>
            <div id="map" class="w-full h-72 rounded-lg border"></div>
            <p class="text-sm text-gray-500 mt-2">Geser pin agar lokasi rumah lebih akurat.</p>
        </div>

        <input type="hidden" name="lat" id="lat" value="{{ old('lat', $draft->lat ?? '') }}">
        <input type="hidden" name="lng" id="lng" value="{{ old('lng', $draft->lng ?? '') }}">

        <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white py-3 rounded-lg font-semibold">
            Lanjut ke Keranjang
        </button>
    </form>
</div>

<script>
function initMap() {
    const latVal = parseFloat(document.getElementById('lat').value);
    const lngVal = parseFloat(document.getElementById('lng').value);

    const defaultLoc = {
        lat: Number.isFinite(latVal) ? latVal : -6.200000,
        lng: Number.isFinite(lngVal) ? lngVal : 106.816666
    };

    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: defaultLoc,
    });

    const marker = new google.maps.Marker({
        position: defaultLoc,
        map,
        draggable: true,
    });

    document.getElementById('lat').value = defaultLoc.lat;
    document.getElementById('lng').value = defaultLoc.lng;

    marker.addListener('dragend', function (e) {
        document.getElementById('lat').value = e.latLng.lat();
        document.getElementById('lng').value = e.latLng.lng();
    });
}
</script>
<script
  src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap&loading=async"
  async defer></script>

@endsection 
