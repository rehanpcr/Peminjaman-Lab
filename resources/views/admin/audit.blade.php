<x-shell title="Audit Log"><section class="card"><form class="filters" method="get">
<x-field label="Peristiwa" name="event" :value="request('event')" /><x-field label="ID pelaku" name="actor_id" type="number" min="1" :value="request('actor_id')" />
<x-field label="Dari tanggal" name="from" type="date" :value="request('from')" /><x-field label="Sampai tanggal" name="to" type="date" :value="request('to')" /><button>Filter</button></form>
<div class="table-wrap"><table><thead><tr><th scope="col">Waktu (WIB)</th><th scope="col">Peristiwa</th><th scope="col">ID pelaku</th><th scope="col">Objek</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td>{{ \App\Support\CampusTime::display($log->created_at, 'd/m/Y H:i:s') }}</td><td>{{ $log->event }}</td><td>{{ $log->actor_id ?? '—' }}</td><td>{{ $log->target_type ? class_basename($log->target_type).' #'.$log->target_id : '—' }}</td></tr>
@empty<tr><td colspan="4">Belum ada catatan yang cocok.</td></tr>@endforelse</tbody></table></div>{{ $logs->links() }}</section></x-shell>
