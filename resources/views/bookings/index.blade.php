<x-shell :title="request()->routeIs('cancellations') ? 'Permintaan Pembatalan' : (auth()->user()->isAdmin() ? 'Peminjaman' : 'Riwayat Peminjaman')">
    <section class="card"><form class="filters" method="get">
    <x-field label="Dari tanggal" name="from" type="date" :value="request('from')" /><x-field label="Sampai tanggal" name="to" type="date" :value="request('to')" />
    @unless(request()->routeIs('cancellations'))<label class="field"><span>Status</span><select name="status"><option value="">Semua status</option>
    @foreach(\App\Enums\BookingStatus::cases() as $state)<option value="{{ $state->value }}" @selected(request('status') === $state->value)>{{ $state->label() }}</option>@endforeach</select></label>@endunless
    <button type="submit">Filter</button></form>
    <x-booking-table :bookings="$bookings" :admin="auth()->user()->isAdmin()" />
    {{ $bookings->links() }}
    </section>
</x-shell>
