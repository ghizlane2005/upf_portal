@props(['eventsUrl'])

{{-- Légende --}}
<div class="flex flex-wrap items-center gap-4 mb-4">
    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Légende :</span>
    <span class="flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-1 rounded-full" style="background:#254ab3">
        <span class="w-2 h-2 rounded-full bg-white/70"></span> Cours
    </span>
    <span class="flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-1 rounded-full" style="background:#059669">
        <span class="w-2 h-2 rounded-full bg-white/70"></span> TD
    </span>
    <span class="flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-1 rounded-full" style="background:#d97706">
        <span class="w-2 h-2 rounded-full bg-white/70"></span> TP
    </span>
</div>

<div id="calendar" style="background:#fff; border-radius:1rem; padding:1rem; box-shadow:0 1px 4px rgba(37,74,179,.08); min-height:550px"></div>

{{-- Tooltip --}}
<div id="fc-tooltip"
     style="display:none; position:fixed; z-index:9999; background:#1e293b; color:#f1f5f9;
            border-radius:.75rem; padding:.75rem 1rem; font-size:.8rem; max-width:260px;
            box-shadow:0 8px 24px rgba(0,0,0,.25); pointer-events:none; line-height:1.6">
</div>

@push('scripts')
<script type="module">
document.addEventListener('DOMContentLoaded', async () => {
    const { Calendar, dayGridPlugin, timeGridPlugin, interactionPlugin } = window.FullCalendar;

    // ── Fetch events ──
    let events = [];
    try {
        const res = await fetch(@json($eventsUrl), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (res.ok) events = await res.json();
    } catch(e) {
        console.warn('EmploiDuTemps fetch error:', e);
    }

    const calendarEl = document.getElementById('calendar');
    const tooltip    = document.getElementById('fc-tooltip');

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        initialView: 'timeGridWeek',
        locale: 'fr',
        firstDay: 1, // lundi
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,timeGridDay',
        },
        buttonText: {
            today:  "Aujourd'hui",
            month:  'Mois',
            week:   'Semaine',
            day:    'Jour',
        },
        slotMinTime: '07:30:00',
        slotMaxTime: '20:00:00',
        slotDuration: '00:30:00',
        slotLabelInterval: '01:00:00',
        allDaySlot: false,
        expandRows: true,
        nowIndicator: true,
        events: events,
        height: 'auto',
        eventDisplay: 'block',

        // ── Event rendering ──
        eventContent: function(arg) {
            const ep  = arg.event.extendedProps;
            const type = (ep.type || 'cours').toUpperCase();
            const mod  = ep.module || arg.event.title;
            const salle = ep.salle  ? `<div style="opacity:.8;font-size:.7rem;margin-top:2px">📍 ${ep.salle}</div>` : '';
            const grp   = ep.groupe ? `<div style="opacity:.7;font-size:.7rem">Gr: ${ep.groupe}</div>` : '';

            return {
                html: `
                    <div style="padding:4px 6px; overflow:hidden; height:100%">
                        <div style="font-weight:700; font-size:.75rem; opacity:.85; letter-spacing:.06em">${type}</div>
                        <div style="font-weight:800; font-size:.8rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis">${mod}</div>
                        ${salle}${grp}
                    </div>
                `
            };
        },

        // ── Tooltip on hover ──
        eventMouseEnter: function(info) {
            const ep  = info.event.extendedProps;
            const col = info.event.backgroundColor || '#254ab3';
            tooltip.innerHTML = `
                <div style="border-bottom:1px solid rgba(255,255,255,.15); padding-bottom:.5rem; margin-bottom:.5rem">
                    <span style="background:${col}; color:#fff; font-size:.65rem; font-weight:800; letter-spacing:.08em;
                                 padding:.15rem .5rem; border-radius:999px; text-transform:uppercase">
                        ${ep.type || 'cours'}
                    </span>
                    <div style="font-weight:800; font-size:.9rem; margin-top:.4rem">${ep.module || ''}</div>
                </div>
                ${ep.salle      ? `<div><span style="opacity:.6">Salle :</span> <strong>${ep.salle}</strong></div>` : ''}
                ${ep.groupe     ? `<div><span style="opacity:.6">Groupe :</span> <strong>${ep.groupe}</strong></div>` : ''}
                ${ep.professeur ? `<div><span style="opacity:.6">Prof :</span> <strong>${ep.professeur}</strong></div>` : ''}
                ${ep.credits    ? `<div><span style="opacity:.6">Crédits :</span> <strong>${ep.credits}</strong></div>` : ''}
            `;
            tooltip.style.display = 'block';
        },
        eventMouseLeave: function() {
            tooltip.style.display = 'none';
        },
        eventDidMount: function(info) {
            info.el.style.borderRadius = '8px';
            info.el.style.border = 'none';
            info.el.style.cursor = 'pointer';
        },
    });

    calendar.render();

    // Move tooltip with mouse
    document.addEventListener('mousemove', (e) => {
        if (tooltip.style.display === 'block') {
            const x = e.clientX + 14;
            const y = e.clientY - 10;
            const tw = tooltip.offsetWidth;
            const th = tooltip.offsetHeight;
            tooltip.style.left = (x + tw > window.innerWidth  ? x - tw - 28 : x) + 'px';
            tooltip.style.top  = (y + th > window.innerHeight ? y - th : y)  + 'px';
        }
    });

    if (window.lucide) lucide.createIcons();
});
</script>
@endpush
