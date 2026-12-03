import { Calendar } from '@fullcalendar/core';
import id from '@fullcalendar/core/locales/id';
import dayGrid from '@fullcalendar/daygrid';
import timeGrid from '@fullcalendar/timegrid';
import luxon from '@fullcalendar/luxon3';

export function mount(element) {
    const select = document.querySelector('#calendar-room');
    const feedback = document.querySelector('#calendar-feedback');
    feedback.classList.remove('calendar-loading');
    let failed = false;
    const calendar = new Calendar(element, {
        plugins: [dayGrid, timeGrid, luxon],
        locale: id,
        timeZone: 'Asia/Jakarta',
        initialView: 'dayGridMonth',
        headerToolbar: { start: 'prev,next today', center: 'title', end: 'dayGridMonth,timeGridWeek,timeGridDay' },
        height: 'auto',
        dayMaxEvents: 3,
        events: { url: element.dataset.events, extraParams: () => ({ room_id: select.value }) },
        loading: (active) => {
            element.setAttribute('aria-busy', String(active));
            if (active) {
                failed = false;
                feedback.textContent = 'Memuat jadwal…';
            } else if (!failed) {
                feedback.textContent = '';
            }
        },
        eventSourceFailure: () => {
            failed = true;
            feedback.textContent = 'Jadwal gagal dimuat. Coba pilih fasilitas kembali.';
        },
    });
    select.addEventListener('change', () => calendar.refetchEvents());
    calendar.render();
}
