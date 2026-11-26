@php
    use App\Enums\BookingStatus;
    $admin = auth()->user()->isAdmin();
@endphp
<x-shell :title="'Peminjaman #'.$booking->id">
<div class="detail-grid">
    <section class="card"><x-status :status="$booking->status" /><h2>{{ $booking->room->name }}</h2>
    <dl class="details"><dt>Gedung</dt><dd>{{ $booking->room->building->name }}</dd><dt>Peminjam</dt><dd>{{ $booking->user->name }}</dd>
    <dt>Waktu (WIB)</dt><dd>{{ \App\Support\CampusTime::display($booking->starts_at, 'd/m/Y H:i') }} – {{ \App\Support\CampusTime::display($booking->ends_at, 'd/m/Y H:i') }}</dd>
    <dt>Peserta</dt><dd>{{ $booking->participants }}</dd><dt>Keperluan</dt><dd>{{ $booking->purpose }}</dd><dt>Catatan Admin</dt><dd>{{ $booking->decision_note ?? '—' }}</dd>
    @if($booking->cancellation_reason)<dt>Alasan pembatalan</dt><dd>{{ $booking->cancellation_reason }}</dd>@endif
    @if($booking->cancellation_decision_note)<dt>Keputusan pembatalan</dt><dd>{{ $booking->cancellation_decision_note }}</dd>@endif
    </dl>
    @if(!$admin && $booking->status === BookingStatus::Approved)<p class="alert">Peminjaman Anda telah disetujui. Silakan menghubungi petugas Security untuk proses pengambilan kunci ruangan.</p>@endif
    @if($admin && in_array($booking->status, [BookingStatus::Pending, BookingStatus::CancellationPending], true))
        <h3>{{ $booking->status === BookingStatus::Pending ? 'Keputusan peminjaman' : 'Keputusan pembatalan' }}</h3>
        <form method="post" action="{{ route($booking->status === BookingStatus::Pending ? 'bookings.decide' : 'cancellations.decide', $booking) }}" class="stack" data-confirm="Simpan keputusan ini?">@csrf
        <x-field label="Catatan (wajib untuk penolakan)" name="note" type="textarea" maxlength="500" />
        <div class="actions"><button name="decision" value="approve">Setujui</button><button class="danger" name="decision" value="reject">Tolak</button></div></form>
    @elseif(!$admin && $booking->starts_at->isFuture() && in_array($booking->status, [BookingStatus::Pending, BookingStatus::Approved], true))
        <h3>Ajukan pembatalan</h3><form method="post" action="{{ route('bookings.cancel', $booking) }}" class="stack" data-confirm="Kirim permintaan pembatalan?">@csrf
        <x-field label="Alasan pembatalan" name="note" type="textarea" maxlength="500" required /><button class="danger">Ajukan pembatalan</button></form>
    @endif
    </section>
    <section class="card"><h2>Riwayat status</h2><ol class="timeline">
    @foreach($booking->histories as $event)<li><x-status :status="$event->to_status" /><small>{{ \App\Support\CampusTime::display($event->created_at, 'd/m/Y H:i') }} WIB</small>@if($event->note)<p>{{ $event->note }}</p>@endif</li>@endforeach
    </ol></section>
</div></x-shell>
