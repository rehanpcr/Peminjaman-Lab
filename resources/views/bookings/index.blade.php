<x-shell :title="request()->routeIs('cancellations') ? 'Permintaan Pembatalan' : (auth()->user()->isAdmin() ? 'Pengajuan Peminjaman' : 'Riwayat Peminjaman')">
    <p class="page-description">Lihat status, jadwal, dan keputusan setiap pengajuan.</p>
    @unless(auth()->user()->isAdmin())
        <x-route-tabs :links="['bookings.index' => 'Riwayat Peminjaman', 'notifications' => 'Notifikasi']" />
    @endunless
    <form class="filters page-filters" method="get">
    <x-field label="Dari tanggal" name="from" type="date" :value="request('from')" /><x-field label="Sampai tanggal" name="to" type="date" :value="request('to')" />
    @unless(request()->routeIs('cancellations'))<label class="field"><span>Status</span><select name="status"><option value="">Semua status</option>
    @foreach(\App\Enums\BookingStatus::cases() as $state)<option value="{{ $state->value }}" @selected(request('status') === $state->value)>{{ $state->label() }}</option>@endforeach</select></label>@endunless
    <button type="submit">Filter</button></form>
    <section class="card">
    <h2>{{ request()->routeIs('cancellations') ? 'Daftar pembatalan' : 'Daftar peminjaman' }}</h2>
    <x-booking-table :bookings="$bookings" :admin="auth()->user()->isAdmin()" />
    {{ $bookings->links() }}
    </section>
</x-shell>
