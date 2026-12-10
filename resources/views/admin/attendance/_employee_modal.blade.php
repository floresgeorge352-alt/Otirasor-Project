@php
    $empNameMap = \App\Models\User::where('role', 'employee')->pluck('id', 'name');
@endphp

<div id="empMonthModal" class="emm-overlay" hidden>
    <div class="emm-box" role="dialog" aria-modal="true" aria-labelledby="emmName">
        <div class="emm-head">
            <div>
                <h3 id="emmName">Loading...</h3>
                <div class="emm-sub" id="emmSub"></div>
            </div>
            <button type="button" class="emm-close" id="emmClose" aria-label="Close">&times;</button>
        </div>

        <div class="emm-nav">
            <button type="button" class="emm-nav-btn" id="emmPrev">← Last month</button>
            <strong id="emmMonthLabel"></strong>
            <button type="button" class="emm-nav-btn" id="emmNext">Next month →</button>
        </div>

        <div class="emm-body" id="emmBody">
            <div class="emm-loading">Loading attendance...</div>
        </div>
    </div>
</div>

<style>
    .emp-link {
        background: none;
        border: 0;
        padding: 0;
        font: inherit;
        font-weight: bold;
        color: inherit;
        cursor: pointer;
        text-align: left;
    }
    .emp-link {
        text-decoration: underline dotted #93c5fd;
        text-underline-offset: 4px;
    }
    .emp-link:hover { color: #0077b6; text-decoration: underline solid #0077b6; }
    .emp-link:focus-visible { outline: 2px solid #0077b6; outline-offset: 3px; border-radius: 4px; }

    .emm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(2, 30, 70, .55);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 99999;
    }
    .emm-overlay[hidden] { display: none; }

    .emm-box {
        background: #fff;
        width: 100%;
        max-width: 880px;
        max-height: 92vh;
        overflow-y: auto;
        border-radius: 16px;
        box-shadow: 0 25px 60px rgba(2, 62, 138, .3);
        font-family: Arial, sans-serif;
    }

    .emm-head {
        position: sticky;
        top: 0;
        background: #023e8a;
        color: #fff;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        z-index: 2;
    }
    .emm-head h3 { font-size: 20px; margin: 0 0 4px; }
    .emm-sub { font-size: 13px; color: #bfdbfe; line-height: 1.5; }
    .emm-close {
        background: rgba(255, 255, 255, .15);
        border: 0;
        color: #fff;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 22px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .emm-close:hover { background: rgba(255, 255, 255, .3); }

    .emm-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }
    .emm-nav strong { color: #023e8a; font-size: 16px; text-align: center; }
    .emm-nav-btn {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #023e8a;
        font-weight: bold;
        font-size: 13px;
        padding: 8px 14px;
        border-radius: 8px;
        cursor: pointer;
        white-space: nowrap;
    }
    .emm-nav-btn:hover:not(:disabled) { background: #eff6ff; border-color: #93c5fd; }
    .emm-nav-btn:disabled { opacity: .4; cursor: not-allowed; }
    .emm-nav-btn:focus-visible { outline: 2px solid #0077b6; outline-offset: 2px; }

    .emm-body { padding: 22px 24px 26px; }
    .emm-loading { text-align: center; color: #6b7280; padding: 40px 0; }

    .emm-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
        gap: 10px;
        margin-bottom: 22px;
    }
    .emm-stat {
        border-radius: 12px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
    }
    .emm-stat b { display: block; font-size: 22px; margin-bottom: 2px; }
    .emm-stat span { font-size: 12px; font-weight: bold; }
    .emm-stat small { display: block; font-size: 11px; margin-top: 3px; opacity: .8; }

    .emm-section-title { color: #023e8a; font-size: 15px; margin: 0 0 10px; }

    .emm-cal-head, .emm-cal {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 6px;
    }
    .emm-cal-head div {
        text-align: center;
        font-size: 12px;
        font-weight: bold;
        color: #6b7280;
        padding-bottom: 4px;
    }
    .emm-day {
        border-radius: 10px;
        min-height: 62px;
        padding: 7px 4px;
        text-align: center;
        font-size: 11px;
        font-weight: bold;
        line-height: 1.25;
        position: relative;
    }
    .emm-day b { display: block; font-size: 16px; margin-bottom: 3px; }
    .emm-day.is-today { box-shadow: 0 0 0 2px #023e8a; }

    .emm-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        margin: 12px 0 24px;
        font-size: 12px;
        color: #4b5563;
    }
    .emm-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .emm-legend i { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }

    .emm-table-wrap { overflow-x: auto; border: 1px solid #e5e7eb; border-radius: 12px; }
    .emm-table { width: 100%; border-collapse: collapse; min-width: 680px; font-size: 13px; }
    .emm-table th {
        background: #f8fafc;
        color: #374151;
        text-align: left;
        padding: 10px 12px;
        font-size: 12px;
        border-bottom: 1px solid #e5e7eb;
    }
    .emm-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; }
    .emm-table tr:last-child td { border-bottom: none; }
    .emm-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }
    .emm-red { color: #dc2626; font-weight: bold; }
    .emm-blue { color: #1d4ed8; font-weight: bold; }
    .emm-muted { color: #9ca3af; }
    .emm-ot-tag { display: block; font-size: 10px; color: #6b7280; font-weight: normal; }

    .st-present    { background: #dcfce7; color: #166534; }
    .st-late       { background: #fef3c7; color: #92400e; }
    .st-undertime  { background: #fee2e2; color: #991b1b; }
    .st-overtime   { background: #dbeafe; color: #1e40af; }
    .st-absent     { background: #dc2626; color: #fff; }
    .st-rest       { background: #f1f5f9; color: #64748b; }
    .st-incomplete { background: #fde68a; color: #78350f; }
    .st-ongoing    { background: #cffafe; color: #155e75; }
    .st-no_time_in { background: #fff7ed; color: #9a3412; border: 1px dashed #fdba74; }
    .st-future     { background: #fff; color: #cbd5e1; border: 1px dashed #e5e7eb; }
    .st-not_hired  { background: #fafafa; color: #d1d5db; }

    @media (max-width: 600px) {
        .emm-body { padding: 16px; }
        .emm-nav { padding: 10px 12px; }
        .emm-nav-btn { padding: 7px 9px; font-size: 12px; }
        .emm-nav strong { font-size: 14px; }
        .emm-day { min-height: 48px; font-size: 9px; }
        .emm-day b { font-size: 13px; }
    }
</style>

<script>
(() => {
    const modal = document.getElementById('empMonthModal');
    const body = document.getElementById('emmBody');
    const nameEl = document.getElementById('emmName');
    const subEl = document.getElementById('emmSub');
    const urlTemplate = @json(route('admin.attendance.employee-monthly', ['employeeId' => '__ID__']));
    const viewMonth = {{ (int) ($month ?? now()->month) }};
    const viewYear = {{ (int) ($year ?? now()->year) }};
    const nameMap = @json($empNameMap);
    const nowMonth = {{ now()->month }};
    const nowYear = {{ now()->year }};
    const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const prevBtn = document.getElementById('emmPrev');
    const nextBtn = document.getElementById('emmNext');
    const monthLabel = document.getElementById('emmMonthLabel');
    let curId = null;
    let curMonth = viewMonth;
    let curYear = viewYear;
    let reqToken = 0;
    let lastTrigger = null;
    let linkifyQueued = false;

    const labels = {
        present: 'Present',
        late: 'Late',
        undertime: 'Undertime',
        overtime: 'Overtime',
        absent: 'Absent',
        rest: 'Rest Day',
        incomplete: 'No Time Out',
        ongoing: 'On Duty',
        no_time_in: 'No Time In Yet',
        future: '',
        not_hired: '—'
    };

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));

    const fmt = m => {
        m = parseInt(m || 0, 10);
        if (!m) return '—';
        const h = Math.floor(m / 60);
        return (h ? h + 'h ' : '') + (m % 60) + 'm';
    };

    function open(employeeId, trigger) {
        lastTrigger = trigger || null;
        curId = employeeId;
        curMonth = viewMonth;
        curYear = viewYear;
        nameEl.textContent = trigger ? trigger.textContent.trim() : 'Loading...';
        subEl.textContent = '';
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        document.getElementById('emmClose').focus();
        load();
    }

    function updateNav() {
        monthLabel.textContent = `${monthNames[curMonth - 1]} ${curYear}`;
        nextBtn.disabled = curYear > nowYear || (curYear === nowYear && curMonth >= nowMonth);
    }

    function shiftMonth(step) {
        curMonth += step;
        if (curMonth < 1) { curMonth = 12; curYear--; }
        if (curMonth > 12) { curMonth = 1; curYear++; }
        load();
    }

    function load() {
        updateNav();
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        body.innerHTML = '<div class="emm-loading">Loading attendance...</div>';
        document.querySelector('.emm-box').scrollTop = 0;

        const token = ++reqToken;
        const url = urlTemplate.replace('__ID__', encodeURIComponent(curId))
            + `?month=${curMonth}&year=${curYear}`;

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => {
                if (!res.ok) throw new Error(res.status);
                return res.json();
            })
            .then(data => {
                if (token !== reqToken) return;
                render(data);
            })
            .catch(() => {
                if (token !== reqToken) return;
                body.innerHTML = '<div class="emm-loading">Hindi ma-load ang attendance. Subukan ulit.</div>';
            })
            .finally(() => {
                if (token !== reqToken) return;
                prevBtn.disabled = false;
                updateNav();
            });
    }

    function close() {
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastTrigger) lastTrigger.focus();
    }

    function render(data) {
        nameEl.textContent = data.employee_name;
        subEl.innerHTML = [
            esc(data.position),
            esc(data.month_year),
            data.schedule ? 'Schedule: ' + esc(data.schedule) : ''
        ].filter(Boolean).join(' &nbsp;|&nbsp; ');

        const t = data.totals;

        let html = `
            <div class="emm-stats">
                <div class="emm-stat st-present"><b>${t.present}</b><span>Present</span><small>${fmt(data.days.reduce((a, d) => a + (d.worked || 0), 0))} worked</small></div>
                <div class="emm-stat st-absent"><b>${t.absent}</b><span>Absent</span></div>
                <div class="emm-stat st-late"><b>${t.late}</b><span>Late</span><small>${fmt(data.total_late)}</small></div>
                <div class="emm-stat st-undertime"><b>${t.undertime}</b><span>Undertime</span><small>${fmt(data.total_undertime)}</small></div>
                <div class="emm-stat st-overtime"><b>${t.overtime}</b><span>Overtime</span><small>${fmt(data.total_overtime)}</small></div>
                <div class="emm-stat st-rest"><b>${t.rest}</b><span>Rest Day</span></div>
                ${t.incomplete ? `<div class="emm-stat st-incomplete"><b>${t.incomplete}</b><span>No Time Out</span></div>` : ''}
            </div>

            <h4 class="emm-section-title">Calendar</h4>
            <div class="emm-cal-head">
                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
            </div>
            <div class="emm-cal">`;

        if (data.days.length) {
            html += '<div></div>'.repeat(data.days[0].dow);
        }

        data.days.forEach(d => {
            const title = labels[d.status] + (d.time_in ? ` • ${d.time_in} - ${d.time_out ?? '—'}` : '');
            html += `<div class="emm-day st-${d.status}${d.is_today ? ' is-today' : ''}" title="${esc(title)}">
                        <b>${d.day}</b>${labels[d.status]}
                     </div>`;
        });

        html += `</div>
            <div class="emm-legend">
                <span><i class="st-present"></i>Present</span>
                <span><i class="st-late"></i>Late</span>
                <span><i class="st-undertime"></i>Undertime</span>
                <span><i class="st-overtime"></i>Overtime</span>
                <span><i class="st-absent"></i>Absent</span>
                <span><i class="st-rest"></i>Rest Day</span>
                <span><i class="st-incomplete"></i>No Time Out</span>
            </div>

            <h4 class="emm-section-title">Daily Details</h4>
            <div class="emm-table-wrap">
                <table class="emm-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Worked</th>
                            <th>Late</th>
                            <th>Undertime</th>
                            <th>Overtime</th>
                        </tr>
                    </thead>
                    <tbody>`;

        const shown = data.days.filter(d => !['future', 'not_hired'].includes(d.status)).reverse();

        if (!shown.length) {
            html += '<tr><td colspan="8" class="emm-muted" style="text-align:center;padding:24px;">Wala pang attendance para sa buwang ito.</td></tr>';
        }

        shown.forEach(d => {
            html += `<tr>
                <td>${esc(d.label)}</td>
                <td><span class="emm-badge st-${d.status}">${labels[d.status]}</span></td>
                <td>${d.time_in ?? '<span class="emm-muted">—</span>'}</td>
                <td>${d.time_out ?? '<span class="emm-muted">—</span>'}</td>
                <td>${fmt(d.worked)}</td>
                <td class="${d.late ? 'emm-red' : 'emm-muted'}">${fmt(d.late)}</td>
                <td class="${d.undertime ? 'emm-red' : 'emm-muted'}">${fmt(d.undertime)}</td>
                <td class="${d.overtime ? 'emm-blue' : 'emm-muted'}">${fmt(d.overtime)}${d.overtime_status ? `<span class="emm-ot-tag">${esc(d.overtime_status)}</span>` : ''}</td>
            </tr>`;
        });

        html += '</tbody></table></div>';
        body.innerHTML = html;
    }

    function linkify() {
        linkifyQueued = false;
        document.querySelectorAll('td').forEach(td => {
            if (td.closest('#empMonthModal')) return;

            const walker = document.createTreeWalker(td, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);

            nodes.forEach(n => {
                const txt = n.nodeValue.trim();
                if (!txt || !Object.prototype.hasOwnProperty.call(nameMap, txt)) return;
                if (!n.parentElement || n.parentElement.closest('a, button, select, option')) return;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'emp-link';
                btn.dataset.employeeId = nameMap[txt];
                btn.title = 'Tingnan ang attendance ngayong buwan';
                btn.textContent = txt;
                n.parentNode.replaceChild(btn, n);
            });
        });
    }

    function queueLinkify() {
        if (linkifyQueued) return;
        linkifyQueued = true;
        requestAnimationFrame(linkify);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', linkify);
    } else {
        linkify();
    }

    new MutationObserver(mutations => {
        if (mutations.some(m => !m.target.closest || !m.target.closest('#empMonthModal'))) {
            queueLinkify();
        }
    }).observe(document.body, { childList: true, subtree: true });

    document.addEventListener('click', e => {
        const btn = e.target.closest('.emp-link[data-employee-id]');
        if (btn) {
            e.preventDefault();
            open(btn.dataset.employeeId, btn);
        }
    });

    prevBtn.addEventListener('click', () => shiftMonth(-1));
    nextBtn.addEventListener('click', () => shiftMonth(1));
    document.getElementById('emmClose').addEventListener('click', close);
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    document.addEventListener('keydown', e => {
        if (modal.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft' && !prevBtn.disabled) shiftMonth(-1);
        if (e.key === 'ArrowRight' && !nextBtn.disabled) shiftMonth(1);
    });
})();
</script>