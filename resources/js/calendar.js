const STORAGE_KEY = 'sulur-tani:calendar:v1';
const DAY_MS = 86400000;

const MONTH_NAMES = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const WEEKDAYS = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

const PHASE_META = {
    semai: {
        name: 'Persemaian',
        cell: 'bg-phase-persemaian-bg text-phase-persemaian-text',
        bar: 'bg-phase-persemaian-bg',
        badge: 'bg-phase-persemaian-bg text-phase-persemaian-text',
        dot: 'bg-phase-persemaian-bg border border-phase-persemaian-text/30',
    },
    vegetatif: {
        name: 'Vegetatif',
        cell: 'bg-phase-vegetatif-bg text-phase-vegetatif-text',
        bar: 'bg-phase-vegetatif-bg',
        badge: 'bg-phase-vegetatif-bg text-phase-vegetatif-text',
        dot: 'bg-phase-vegetatif-bg border border-phase-vegetatif-text/30',
    },
    bunga: {
        name: 'Pembungaan',
        cell: 'bg-phase-pembungaan-bg text-phase-pembungaan-text',
        bar: 'bg-phase-pembungaan-bg',
        badge: 'bg-phase-pembungaan-bg text-phase-pembungaan-text',
        dot: 'bg-phase-pembungaan-bg border border-phase-pembungaan-text/30',
    },
    buah: {
        name: 'Pembuahan',
        cell: 'bg-phase-pembuahan-bg text-phase-pembuahan-text',
        bar: 'bg-phase-pembuahan-bg',
        badge: 'bg-phase-pembuahan-bg text-phase-pembuahan-text',
        dot: 'bg-phase-pembuahan-bg border border-phase-pembuahan-text/30',
    },
    panen: {
        name: 'Panen',
        cell: 'bg-phase-panen-bg text-phase-panen-text',
        bar: 'bg-phase-panen-bg',
        badge: 'bg-phase-panen-bg text-phase-panen-text',
        dot: 'bg-phase-panen-bg border border-phase-panen-text/30',
    },
};

const TASK_META = {
    pupuk: { label: 'Jadwal Pupuk', dot: 'bg-[#1F5E3B]' },
    perawatan: { label: 'Perawatan', dot: 'bg-[#0284C7]' },
    panen: { label: 'Panen', dot: 'bg-[#D99B26]' },
};

const pad2 = (value) => String(value).padStart(2, '0');

const parseIso = (iso) => {
    if (typeof iso !== 'string' || ! /^\d{4}-\d{2}-\d{2}$/.test(iso)) {
        return null;
    }

    const [year, month, day] = iso.split('-').map(Number);
    const date = new Date(Date.UTC(year, month - 1, day));

    if (date.getUTCFullYear() !== year || date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) {
        return null;
    }

    return date;
};

const toIso = (date) => `${date.getUTCFullYear()}-${pad2(date.getUTCMonth() + 1)}-${pad2(date.getUTCDate())}`;

const addDays = (iso, count) => {
    const date = parseIso(iso);
    if (! date) {
        return iso;
    }

    date.setUTCDate(date.getUTCDate() + count);

    return toIso(date);
};

const diffDays = (fromIso, toIsoString) => {
    const from = parseIso(fromIso);
    const to = parseIso(toIsoString);

    if (! from || ! to) {
        return NaN;
    }

    return Math.round((to.getTime() - from.getTime()) / DAY_MS);
};

const isValidIso = (value) => parseIso(value) !== null;

const localTodayIso = () => {
    const now = new Date();

    return `${now.getFullYear()}-${pad2(now.getMonth() + 1)}-${pad2(now.getDate())}`;
};

const formatShortDate = (iso) => {
    const date = parseIso(iso);
    if (! date) {
        return '—';
    }

    return `${date.getUTCDate()} ${MONTH_SHORT[date.getUTCMonth()]} ${date.getUTCFullYear()}`;
};

const formatDisplayDate = (iso) => {
    const date = parseIso(iso);
    if (! date) {
        return '';
    }

    return `${pad2(date.getUTCDate())}/${pad2(date.getUTCMonth() + 1)}/${date.getUTCFullYear()}`;
};

const parseDisplayDate = (value) => {
    const match = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec(String(value).trim());
    if (! match) {
        return null;
    }

    const iso = `${match[3]}-${pad2(Number(match[2]))}-${pad2(Number(match[1]))}`;

    return isValidIso(iso) ? iso : null;
};

window.calendarPage = function calendarPage(config) {
    const initialToday = isValidIso(config.today) ? config.today : localTodayIso();
    const initialVarietySlug = config.initialVarietySlug && (config.varieties ?? []).some((item) => item.slug === config.initialVarietySlug)
        ? config.initialVarietySlug
        : ((config.varieties ?? [])[0]?.slug ?? '');

    return {
        varieties: config.varieties ?? [],
        season: {
            current_season: 'hujan',
            rainy_months: [11, 12, 1, 2, 3],
            dry_months: [4, 5, 6, 7, 8, 9, 10],
            rainy_message: '',
            dry_message: '',
            ...(config.season ?? {}),
        },
        todayIso: initialToday,
        weekdayLabels: WEEKDAYS,

        varietySlug: initialVarietySlug,
        startDate: initialToday,
        startDateDisplay: formatDisplayDate(initialToday),
        zone: config.defaultZone === 'tinggi' ? 'tinggi' : 'rendah',
        selectedDate: initialToday,
        viewYear: Number(initialToday.slice(0, 4)),
        viewMonth: Number(initialToday.slice(5, 7)),

        plans: [],
        activePlanId: null,
        checks: {},
        dateError: '',
        notice: '',
        noticeTimer: null,
        storageAvailable: true,

        init() {
            const hasSaved = this.readStorage();

            if (! config.hasVarietyQuery && hasSaved) {
                const active = this.plans.find((plan) => plan.id === this.activePlanId);

                if (active) {
                    this.varietySlug = active.varietySlug;
                    this.startDate = active.startDate;
                    this.zone = active.zone;
                } else {
                    this.activePlanId = null;
                }
            }

            this.startDateDisplay = formatDisplayDate(this.startDate);
            this.syncActivePlanToSignature(false);
            this.selectedDate = this.startDate;
            this.setViewTo(this.startDate);
        },

        /* ----------------------------- Data turunan ----------------------------- */

        get variety() {
            return this.varieties.find((item) => item.slug === this.varietySlug) ?? this.varieties[0] ?? null;
        },
        get phases() {
            return this.variety?.phases ?? [];
        },
        get days() {
            return Number(this.variety?.days ?? 0);
        },
        get endDate() {
            return addDays(this.startDate, this.days);
        },
        get cycleRangeLabel() {
            return `${formatShortDate(this.startDate)} → ${formatShortDate(this.endDate)} (${this.days} hari)`;
        },
        get harvestDay() {
            const panen = this.phases.find((phase) => phase.key === 'panen');

            return panen ? Number(panen.start_day) : this.days;
        },
        get harvestDate() {
            return addDays(this.startDate, Math.max(0, this.harvestDay - 1));
        },
        get cycleStatus() {
            const diff = diffDays(this.startDate, localTodayIso());

            if (Number.isNaN(diff)) {
                return { label: 'Rencana', class: 'bg-primary-soft text-primary' };
            }
            if (diff < 0) {
                return { label: 'Belum Dimulai', class: 'bg-accent-soft text-phase-panen-text' };
            }
            if (diff > this.days) {
                return { label: 'Selesai', class: 'bg-primary-soft text-primary' };
            }

            return { label: `Aktif · Hari ke-${diff + 1}`, class: 'bg-primary-soft text-primary' };
        },
        get phaseBarSegments() {
            const total = this.phases.reduce((sum, phase) => sum + Math.max(1, Number(phase.bar_days) || 0), 0);

            return this.phases.map((phase) => {
                const days = Math.max(1, Number(phase.bar_days) || 0);
                const meta = this.phaseMeta(phase.key);

                return {
                    key: phase.key,
                    name: phase.name,
                    days,
                    percent: total > 0 ? (days / total) * 100 : 0,
                    barClass: meta.bar,
                    dotClass: meta.dot,
                };
            });
        },
        get cycleMonths() {
            const start = parseIso(this.startDate);
            const end = parseIso(this.endDate);
            if (! start || ! end) {
                return [];
            }

            const months = [];
            let year = start.getUTCFullYear();
            let month = start.getUTCMonth() + 1;
            const endYear = end.getUTCFullYear();
            const endMonth = end.getUTCMonth() + 1;
            let guard = 0;

            while ((year < endYear || (year === endYear && month <= endMonth)) && guard < 48) {
                if (! months.includes(month)) {
                    months.push(month);
                }
                month += 1;
                if (month > 12) {
                    month = 1;
                    year += 1;
                }
                guard += 1;
            }

            return months;
        },
        get rainyMonthsInCycle() {
            const rainyMonths = (this.season.rainy_months ?? []).map(Number);

            return this.cycleMonths.filter((month) => rainyMonths.includes(month));
        },
        get rainToleranceLevel() {
            const text = String(this.variety?.rain_tolerance ?? '').trim().toLowerCase();

            if (text.startsWith('rendah')) {
                return 'rendah';
            }
            if (text.startsWith('sedang')) {
                return 'sedang';
            }
            if (text.startsWith('baik')) {
                return 'baik';
            }

            return 'sedang';
        },
        get isRainTolerant() {
            return this.rainToleranceLevel === 'baik';
        },
        get seasonAnalysis() {
            const rainyMonths = this.rainyMonthsInCycle;
            const rainyList = rainyMonths.map((month) => MONTH_NAMES[month - 1]).join(', ');
            const allMonths = this.cycleMonths.map((month) => MONTH_NAMES[month - 1]).join(', ');
            const varietyName = this.variety?.name ?? 'varietas ini';
            const tolerance = this.variety?.rain_tolerance ?? '—';
            const rainyMessage = String(this.season.rainy_message ?? '').trim();
            const dryMessage = String(this.season.dry_message ?? '').trim();

            if (rainyMonths.length > 0 && ! this.isRainTolerant) {
                return {
                    tone: 'warning',
                    containerClass: 'bg-[#FEE2E2] text-[#991B1B]',
                    title: 'Analisis Musim Bali · Waspada Hujan',
                    message: rainyMessage || 'Siklus tanam melewati Musim Hujan Bali. Jaga drainase dan tinggikan bedengan.',
                    note: `Bulan hujan dalam siklus: ${rainyList} · Ketahanan hujan ${varietyName}: ${tolerance}.`,
                };
            }

            if (rainyMonths.length > 0) {
                return {
                    tone: 'info',
                    containerClass: 'bg-[#E0F2FE] text-[#075985]',
                    title: 'Analisis Musim Bali · Aman Terhadap Hujan',
                    message: `Siklus tanam melewati Musim Hujan Bali pada ${rainyList}, tetapi ${varietyName} memiliki ketahanan hujan yang baik. Tetap jaga drainase dan tinggikan bedengan.`,
                    note: `Bulan hujan dalam siklus: ${rainyList} · Ketahanan hujan ${varietyName}: ${tolerance}.`,
                };
            }

            return {
                tone: 'info',
                containerClass: 'bg-[#E0F2FE] text-[#075985]',
                title: 'Analisis Musim Bali · Musim Kemarau',
                message: dryMessage || 'Siklus tanam berada pada Musim Kemarau Bali. Perbanyak penyiraman dan gunakan mulsa.',
                note: `Bulan dalam siklus: ${allMonths} · Ketahanan hujan ${varietyName}: ${tolerance}.`,
            };
        },
        get viewMonthTitle() {
            return `${MONTH_NAMES[this.viewMonth - 1] ?? ''} ${this.viewYear}`;
        },
        get monthCells() {
            const year = this.viewYear;
            const month = this.viewMonth;
            const firstDay = new Date(Date.UTC(year, month - 1, 1));
            const daysInMonth = new Date(Date.UTC(year, month, 0)).getUTCDate();
            const leading = (firstDay.getUTCDay() + 6) % 7;
            const cells = [];

            for (let index = 0; index < leading; index += 1) {
                cells.push({ key: `empty-${year}-${month}-${index}`, empty: true, inCycle: false, taskTypes: [] });
            }

            for (let day = 1; day <= daysInMonth; day += 1) {
                const iso = `${year}-${pad2(month)}-${pad2(day)}`;
                const diff = diffDays(this.startDate, iso);
                const inCycle = diff >= 0 && diff <= this.days;
                const dayNumber = diff + 1;
                const phase = inCycle ? this.phaseForDay(dayNumber) : null;

                cells.push({
                    key: iso,
                    empty: false,
                    day,
                    iso,
                    inCycle,
                    dayNumber,
                    phase,
                    meta: phase ? this.phaseMeta(phase.key) : null,
                    taskTypes: inCycle ? this.taskTypesForDate(iso) : [],
                    isSelected: iso === this.selectedDate,
                    isToday: iso === this.todayIso,
                    isHarvestDay: inCycle && dayNumber === this.harvestDay,
                });
            }

            return cells;
        },
        get selectedDateInfo() {
            if (! this.selectedDate) {
                return null;
            }

            const diff = diffDays(this.startDate, this.selectedDate);
            if (Number.isNaN(diff) || diff < 0 || diff > this.days) {
                return null;
            }

            const dayNumber = diff + 1;
            const phase = this.phaseForDay(dayNumber);
            if (! phase) {
                return null;
            }

            return {
                iso: this.selectedDate,
                dayNumber,
                phase,
                meta: this.phaseMeta(phase.key),
                tasks: this.tasksForDate(this.selectedDate),
                dateLabel: formatShortDate(this.selectedDate),
            };
        },
        get signature() {
            return `${this.varietySlug}|${this.startDate}|${this.zone}`;
        },

        /* ----------------------------- Helper fase & tugas ----------------------------- */

        phaseMeta(key) {
            return PHASE_META[key] ?? PHASE_META.semai;
        },
        taskDotClass(type) {
            return TASK_META[type]?.dot ?? 'bg-text-secondary';
        },
        phaseForDay(day) {
            const harvest = this.phases.find((phase) => phase.key === 'panen');

            for (const phase of this.phases) {
                if (phase.key === 'panen') {
                    continue;
                }
                if (day >= phase.start_day && day <= phase.end_day) {
                    return phase;
                }
            }

            if (harvest && day >= harvest.start_day) {
                return harvest;
            }

            return this.phases[this.phases.length - 1] ?? null;
        },
        tasksForDate(iso) {
            if (! this.variety) {
                return [];
            }

            const diff = diffDays(this.startDate, iso);
            if (Number.isNaN(diff) || diff < 0 || diff > this.days) {
                return [];
            }

            const day = diff + 1;

            return (this.variety.tasks ?? []).filter((task) => Number(task.day) === day);
        },
        taskTypesForDate(iso) {
            const present = new Set(this.tasksForDate(iso).map((task) => task.type));

            return ['pupuk', 'perawatan', 'panen'].filter((type) => present.has(type));
        },
        cellClass(cell) {
            if (cell.empty) {
                return 'cursor-default border-[#EEF2EF] bg-[#F5F7F5]';
            }
            if (! cell.inCycle) {
                return 'cursor-default border-[#EEF2EF] bg-[#F5F7F5] text-text-secondary/70';
            }

            const base = cell.meta?.cell ?? 'bg-primary-soft text-primary';

            if (cell.isSelected) {
                return `${base} cursor-pointer border-[#1F5E3B] shadow-[0_2px_8px_rgba(31,94,59,0.18)]`;
            }

            return `${base} cursor-pointer border-transparent hover:border-primary/30`;
        },
        cellAriaLabel(cell) {
            if (cell.empty) {
                return '';
            }

            const base = `Tanggal ${cell.day} ${MONTH_NAMES[this.viewMonth - 1]} ${this.viewYear}`;
            if (! cell.inCycle) {
                return `${base}, di luar siklus tanam`;
            }

            const phase = cell.phase ? `, fase ${cell.phase.name}` : '';
            const today = cell.isToday ? ', hari ini' : '';

            return `${base}${phase}, hari ke-${cell.dayNumber}${today}`;
        },

        /* ----------------------------- Navigasi kalender ----------------------------- */

        setViewTo(iso) {
            const date = parseIso(iso);
            if (! date) {
                return;
            }

            this.viewYear = date.getUTCFullYear();
            this.viewMonth = date.getUTCMonth() + 1;
        },
        changeMonth(delta) {
            let month = this.viewMonth + delta;
            let year = this.viewYear;

            while (month > 12) {
                month -= 12;
                year += 1;
            }
            while (month < 1) {
                month += 12;
                year -= 1;
            }

            this.viewYear = year;
            this.viewMonth = month;
        },
        selectDate(iso) {
            if (! isValidIso(iso)) {
                return;
            }

            const diff = diffDays(this.startDate, iso);
            if (diff < 0 || diff > this.days) {
                return;
            }

            this.selectedDate = iso;
        },
        goToHarvestMonth() {
            this.selectedDate = this.harvestDate;
            this.setViewTo(this.harvestDate);
        },

        /* ----------------------------- Form rencana ----------------------------- */

        formatDateTyping(rawValue) {
            const raw = String(rawValue ?? '').trim();

            if (/^\d{4}-\d{2}-\d{2}$/.test(raw) && isValidIso(raw)) {
                return formatDisplayDate(raw);
            }

            const digits = raw.replace(/\D/g, '').slice(0, 8);

            if (digits.length > 4) {
                return `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            }
            if (digits.length > 2) {
                return `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }

            return digits;
        },
        onStartDateInput(event) {
            this.startDateDisplay = this.formatDateTyping(event.target.value);
            event.target.value = this.startDateDisplay;
            if (this.dateError) {
                this.dateError = '';
            }

            if (this.startDateDisplay.length === 10) {
                const iso = parseDisplayDate(this.startDateDisplay);
                if (iso) {
                    this.applyStartDate(iso);
                }
            }
        },
        commitStartDate() {
            const iso = parseDisplayDate(this.startDateDisplay);

            if (! iso) {
                this.dateError = 'Format tanggal harus DD/MM/YYYY dan tanggalnya valid.';
                return false;
            }

            this.dateError = '';
            if (iso !== this.startDate) {
                this.applyStartDate(iso);
            }

            return true;
        },
        onNativeDatePicked(value) {
            if (isValidIso(value)) {
                this.dateError = '';
                this.applyStartDate(value);
            }
        },
        openNativeDatePicker() {
            const input = this.$refs.nativeDate;

            if (input && typeof input.showPicker === 'function') {
                try {
                    input.showPicker();
                    return;
                } catch (error) {
                    // Abaikan bila browser memblokir pemilih tanggal bawaan.
                }
            }

            this.$refs.dateTextInput?.focus();
        },
        applyStartDate(iso) {
            if (! isValidIso(iso)) {
                return;
            }

            this.startDate = iso;
            this.startDateDisplay = formatDisplayDate(iso);
            this.selectedDate = iso;
            this.setViewTo(iso);
            this.syncActivePlanToSignature();
            this.persist();
        },
        changeVariety(slug) {
            if (! this.varieties.some((item) => item.slug === slug) || slug === this.varietySlug) {
                return;
            }

            this.varietySlug = slug;
            this.selectedDate = this.startDate;
            this.setViewTo(this.startDate);
            this.dateError = '';
            this.syncActivePlanToSignature();
            this.persist();
        },
        changeZone(value) {
            const zone = value === 'tinggi' ? 'tinggi' : 'rendah';
            if (zone === this.zone) {
                return;
            }

            this.zone = zone;
            this.syncActivePlanToSignature();
            this.persist();
        },
        zoneLabel(zone) {
            return zone === 'tinggi' ? 'Dataran Tinggi' : 'Dataran Rendah';
        },

        /* ----------------------------- Tugas selesai ----------------------------- */

        isTaskDone(task, iso) {
            return Boolean(this.checks[this.signature]?.[iso]?.[task.id]);
        },
        toggleTask(task, iso, checked) {
            const signature = this.signature;

            if (! this.checks[signature]) {
                this.checks[signature] = {};
            }
            if (! this.checks[signature][iso]) {
                this.checks[signature][iso] = {};
            }

            if (checked) {
                this.checks[signature][iso][task.id] = true;
            } else {
                delete this.checks[signature][iso][task.id];
            }

            if (Object.keys(this.checks[signature][iso]).length === 0) {
                delete this.checks[signature][iso];
            }
            if (Object.keys(this.checks[signature]).length === 0) {
                delete this.checks[signature];
            }

            this.persist();
        },
        doneCountForSelectedDate() {
            const info = this.selectedDateInfo;
            if (! info) {
                return 0;
            }

            return info.tasks.filter((task) => this.isTaskDone(task, info.iso)).length;
        },

        /* ----------------------------- Rencana tersimpan ----------------------------- */

        planSignature(plan) {
            return `${plan.varietySlug}|${plan.startDate}|${plan.zone}`;
        },
        syncActivePlanToSignature(persist = true) {
            const matched = this.plans.find((plan) => this.planSignature(plan) === this.signature) ?? null;
            this.activePlanId = matched ? matched.id : null;

            if (persist) {
                this.persist();
            }
        },
        isActivePlan(plan) {
            return this.activePlanId === plan.id && this.planSignature(plan) === this.signature;
        },
        planLabel(plan) {
            const variety = this.varieties.find((item) => item.slug === plan.varietySlug);

            return variety ? `${variety.plant_name} ${variety.name}` : plan.varietySlug;
        },
        planMeta(plan) {
            return `Mulai ${formatShortDate(plan.startDate)} · ${this.zoneLabel(plan.zone)}`;
        },
        savePlan() {
            if (! this.commitStartDate()) {
                return;
            }

            const signature = this.signature;
            const existing = this.plans.find((plan) => this.planSignature(plan) === signature);

            if (existing) {
                existing.updatedAt = Date.now();
                this.activePlanId = existing.id;
                this.persist();
                this.showNotice('Rencana ini sudah tersimpan dan dijadikan rencana aktif.');
                return;
            }

            const plan = {
                id: (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function')
                    ? crypto.randomUUID()
                    : `plan-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
                varietySlug: this.varietySlug,
                startDate: this.startDate,
                zone: this.zone,
                createdAt: Date.now(),
                updatedAt: Date.now(),
            };

            this.plans.unshift(plan);
            this.activePlanId = plan.id;
            this.persist();
            this.showNotice('Rencana berhasil disimpan.');
        },
        selectPlan(planId) {
            const plan = this.plans.find((item) => item.id === planId);
            if (! plan || ! this.varieties.some((item) => item.slug === plan.varietySlug)) {
                return;
            }

            this.varietySlug = plan.varietySlug;
            this.startDate = plan.startDate;
            this.startDateDisplay = formatDisplayDate(plan.startDate);
            this.zone = plan.zone;
            this.dateError = '';
            this.activePlanId = plan.id;
            this.selectedDate = plan.startDate;
            this.setViewTo(plan.startDate);
            this.persist();
            this.showNotice(`Rencana "${this.planLabel(plan)}" dimuat.`);
        },
        deletePlan(planId) {
            const index = this.plans.findIndex((plan) => plan.id === planId);
            if (index === -1) {
                return;
            }

            const [removed] = this.plans.splice(index, 1);
            const removedSignature = this.planSignature(removed);
            if (! this.plans.some((plan) => this.planSignature(plan) === removedSignature)) {
                delete this.checks[removedSignature];
            }

            if (this.activePlanId === removed.id) {
                this.activePlanId = null;

                if (this.plans.length > 0) {
                    const nextPlan = this.plans[Math.min(index, this.plans.length - 1)];
                    this.selectPlan(nextPlan.id);
                    this.showNotice('Rencana dihapus.');
                    return;
                }

                this.varietySlug = this.varieties[0]?.slug ?? '';
                this.startDate = this.todayIso;
                this.startDateDisplay = formatDisplayDate(this.startDate);
                this.zone = config.defaultZone === 'tinggi' ? 'tinggi' : 'rendah';
                this.dateError = '';
                this.selectedDate = this.startDate;
                this.setViewTo(this.startDate);
                this.syncActivePlanToSignature(false);
            }

            this.persist();
            this.showNotice('Rencana dihapus.');
        },
        showNotice(message) {
            this.notice = message;

            if (this.noticeTimer) {
                window.clearTimeout(this.noticeTimer);
            }

            this.noticeTimer = window.setTimeout(() => {
                if (this.notice === message) {
                    this.notice = '';
                }
            }, 3200);
        },

        /* ----------------------------- Penyimpanan lokal ----------------------------- */

        readStorage() {
            try {
                const raw = window.localStorage.getItem(STORAGE_KEY);
                if (! raw) {
                    return false;
                }

                const data = JSON.parse(raw);
                if (! data || typeof data !== 'object') {
                    return false;
                }

                const plans = Array.isArray(data.plans) ? data.plans : [];
                this.plans = plans
                    .filter((plan) => plan
                        && typeof plan.id === 'string'
                        && typeof plan.varietySlug === 'string'
                        && this.varieties.some((item) => item.slug === plan.varietySlug)
                        && isValidIso(plan.startDate)
                        && (plan.zone === 'rendah' || plan.zone === 'tinggi'))
                    .map((plan) => ({
                        id: plan.id,
                        varietySlug: plan.varietySlug,
                        startDate: plan.startDate,
                        zone: plan.zone,
                        createdAt: Number(plan.createdAt) || Date.now(),
                        updatedAt: Number(plan.updatedAt) || Date.now(),
                    }));

                this.checks = (data.checks && typeof data.checks === 'object' && ! Array.isArray(data.checks)) ? data.checks : {};
                this.activePlanId = typeof data.activePlanId === 'string' ? data.activePlanId : null;
                if (! this.plans.some((plan) => plan.id === this.activePlanId)) {
                    this.activePlanId = null;
                }

                return true;
            } catch (error) {
                this.storageAvailable = false;

                return false;
            }
        },
        persist() {
            try {
                window.localStorage.setItem(STORAGE_KEY, JSON.stringify({
                    plans: this.plans,
                    activePlanId: this.activePlanId,
                    checks: this.checks,
                }));
                this.storageAvailable = true;
            } catch (error) {
                this.storageAvailable = false;
            }
        },
    };
};
