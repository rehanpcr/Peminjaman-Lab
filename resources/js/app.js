import Alpine from '@alpinejs/csp';
import '@fontsource-variable/inter';
import {
    ArrowRight, Bell, Building2, CalendarDays, CalendarX, ChartNoAxesColumn,
    Check, CircleCheck, CircleUserRound, ClipboardList, Clock, DoorOpen, GraduationCap,
    History, LayoutDashboard, LockKeyhole, LogOut, Menu, Plus, ShieldCheck, SquarePlus, Users, createIcons,
} from 'lucide';

Alpine.start();
createIcons({ icons: {
    ArrowRight, Bell, Building2, CalendarDays, CalendarX, ChartNoAxesColumn,
    Check, CircleCheck, CircleUserRound, ClipboardList, Clock, DoorOpen, GraduationCap,
    History, LayoutDashboard, LockKeyhole, LogOut, Menu, Plus, ShieldCheck, SquarePlus, Users,
} });

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
            return;
        }
        if (form.getAttribute('aria-busy') === 'true') {
            event.preventDefault();
            return;
        }
        form.setAttribute('aria-busy', 'true');
    });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[aria-busy]').forEach((form) => form.removeAttribute('aria-busy'));
});

const calendar = document.querySelector('#calendar');
if (calendar) {
    import('./calendar').then(({ mount }) => mount(calendar)).catch(() => {
        document.querySelector('#calendar-feedback').textContent = 'Kalender gagal dimuat.';
    });
}

const charts = document.querySelectorAll('[data-chart]');
if (charts.length) {
    import('./charts').then(({ mount }) => charts.forEach(mount));
}
