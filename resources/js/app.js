import Alpine from '@alpinejs/csp';
import '@fontsource-variable/inter';
import './workspace';
import {
    ArrowRight, Bell, Building2, CalendarDays, CalendarX, ChartColumn, Circle, CircleCheck,
    ClipboardList, Clock, DoorOpen, Eye, History, LayoutDashboard, LogOut, Menu, Plus,
    Shield, User, Users, createIcons,
} from 'lucide';

Alpine.start();
createIcons({ icons: {
    ArrowRight, Bell, Building2, CalendarDays, CalendarX, ChartColumn, Circle, CircleCheck,
    ClipboardList, Clock, DoorOpen, Eye, History, LayoutDashboard, LogOut, Menu, Plus,
    Shield, User, Users,
} });

document.querySelectorAll('[data-password-toggle]').forEach(button => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (!input) return;

    button.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});

const confirmation = document.querySelector('#action-confirmation');
let pendingSubmission;
let confirmedForm;

confirmation?.addEventListener('close', () => {
    const submission = pendingSubmission;
    pendingSubmission = undefined;
    if (!submission || confirmation.returnValue !== 'confirm') return;

    confirmedForm = submission.form;
    try {
        submission.form.requestSubmit(submission.button ?? undefined);
    } finally {
        confirmedForm = undefined;
    }
});

document.querySelectorAll('form:not([method="dialog"])').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.getAttribute('aria-busy') === 'true') {
            event.preventDefault();
            return;
        }
        if (form.dataset.confirm && form !== confirmedForm) {
            if (confirmation && typeof confirmation.showModal === 'function') {
                event.preventDefault();
                if (confirmation.open) return;
                pendingSubmission = { form, button: event.submitter };
                confirmation.returnValue = '';
                const accountStatus = form.hasAttribute('data-confirm-account-status') ? form.elements.namedItem('active')?.value : null;
                const deactivating = accountStatus === '0';
                const destructive = deactivating || event.submitter?.classList.contains('danger');
                confirmation.querySelector('h2').textContent = deactivating
                    ? 'Nonaktifkan akun?'
                    : event.submitter?.dataset.confirmTitle ?? form.dataset.confirmTitle ?? 'Konfirmasi tindakan';
                confirmation.querySelector('[data-confirm-message]').textContent = form.dataset.confirm;
                const submit = confirmation.querySelector('button[value="confirm"]');
                submit.textContent = deactivating ? 'Nonaktifkan' : event.submitter?.textContent.trim() || 'Konfirmasi';
                submit.classList.toggle('danger', Boolean(destructive));
                submit.classList.toggle('navy-button', !destructive);
                confirmation.showModal();
                return;
            }
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
                return;
            }
        }
        form.setAttribute('aria-busy', 'true');
    });
});

const roomPicker = document.querySelector('#booking-room');
if (roomPicker) {
    const renderRoom = () => {
        const room = roomPicker.selectedOptions[0]?.dataset;
        document.querySelector('[data-room-summary="name"]').textContent = room?.roomName ?? 'Belum dipilih';
        document.querySelector('[data-room-summary="location"]').textContent = room?.roomLocation ?? '—';
        document.querySelector('[data-room-summary="capacity"]').textContent = room?.roomCapacity ? room.roomCapacity + ' peserta' : '—';
    };
    roomPicker.addEventListener('change', renderRoom);
    renderRoom();
}
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[aria-busy]').forEach((form) => form.removeAttribute('aria-busy'));
});

const calendar = document.querySelector('#calendar');
if (calendar) {
    import('./calendar').then(({ mount }) => mount(calendar)).catch(() => {
        const feedback = document.querySelector('#calendar-feedback');
        feedback.classList.remove('calendar-loading');
        feedback.textContent = 'Kalender gagal dimuat.';
    });
}

const charts = document.querySelectorAll('[data-chart]');
if (charts.length) {
    import('./charts').then(({ mount }) => charts.forEach(mount));
}
