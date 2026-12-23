const MONTH_FULL = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

const normalizeMonths = (list) => {
    const values = Array.isArray(list) ? list : [];

    return [...new Set(
        values
            .map((value) => Number(value))
            .filter((value) => Number.isInteger(value) && value >= 1 && value <= 12),
    )].sort((a, b) => a - b);
};

const monthRangeLabel = (months) => {
    const values = normalizeMonths(months);

    if (values.length === 0) {
        return 'Belum ada bulan dipilih';
    }
    if (values.length === 1) {
        return MONTH_FULL[values[0] - 1];
    }

    const count = values.length;
    let gapIndex = null;
    let gaps = 0;

    for (let index = 0; index < count; index += 1) {
        const current = values[index];
        const next = values[(index + 1) % count];
        const expected = current === 12 ? 1 : current + 1;

        if (next !== expected) {
            gaps += 1;
            gapIndex = index;
        }
    }

    if (gaps === 0) {
        return `${MONTH_FULL[values[0] - 1]} – ${MONTH_FULL[values[count - 1] - 1]}`;
    }
    if (gaps === 1 && gapIndex !== null) {
        const start = values[(gapIndex + 1) % count];
        const end = values[gapIndex];

        return `${MONTH_FULL[start - 1]} – ${MONTH_FULL[end - 1]}`;
    }

    return values.map((month) => MONTH_FULL[month - 1]).join(', ');
};

window.seasonSettingsPage = function seasonSettingsPage(config) {
    const months = Array.isArray(config.months) ? config.months : [];

    return {
        months,
        currentMonth: Number(config.currentMonth) || new Date().getMonth() + 1,
        dryMonths: normalizeMonths(config.dryMonths),
        rainyMonths: normalizeMonths(config.rainyMonths),
        autoDetect: Boolean(config.autoDetect),
        currentSeason: config.currentSeason === 'kemarau' ? 'kemarau' : 'hujan',

        get dryRangeLabel() {
            return monthRangeLabel(this.dryMonths);
        },
        get rainyRangeLabel() {
            return monthRangeLabel(this.rainyMonths);
        },
        get dryCountLabel() {
            return `${this.dryMonths.length} bulan`;
        },
        get rainyCountLabel() {
            return `${this.rainyMonths.length} bulan`;
        },
        get currentMonthLabel() {
            return MONTH_FULL[this.currentMonth - 1] ?? '';
        },
        get detectedSeason() {
            if (this.rainyMonths.includes(this.currentMonth)) {
                return 'hujan';
            }
            if (this.dryMonths.includes(this.currentMonth)) {
                return 'kemarau';
            }

            return this.currentSeason;
        },
        get activeSeasonPreview() {
            return this.autoDetect ? this.detectedSeason : this.currentSeason;
        },
        get activeSeasonPreviewLabel() {
            return this.activeSeasonPreview === 'hujan' ? 'Musim Hujan' : 'Musim Kemarau';
        },

        isDry(month) {
            return this.dryMonths.includes(Number(month));
        },
        isRainy(month) {
            return this.rainyMonths.includes(Number(month));
        },
        toggleDry(month, checked) {
            const value = Number(month);

            if (checked) {
                this.dryMonths = normalizeMonths([...this.dryMonths, value]);
                this.rainyMonths = this.rainyMonths.filter((item) => item !== value);
                return;
            }

            this.dryMonths = this.dryMonths.filter((item) => item !== value);
        },
        toggleRainy(month, checked) {
            const value = Number(month);

            if (checked) {
                this.rainyMonths = normalizeMonths([...this.rainyMonths, value]);
                this.dryMonths = this.dryMonths.filter((item) => item !== value);
                return;
            }

            this.rainyMonths = this.rainyMonths.filter((item) => item !== value);
        },
    };
};

window.stageForm = function stageForm(config) {
    let sequence = 0;

    const normalizeRows = (rows) => {
        if (! Array.isArray(rows)) {
            return [];
        }

        return rows.map((row, index) => ({
            key: row.key ?? `row-${index}`,
            id: row.id ?? '',
            fertilizer_name: row.fertilizer_name ?? '',
            type: row.type === 'anorganik' ? 'anorganik' : 'organik',
            trigger_day: row.trigger_day ?? '',
            dosage: row.dosage ?? '',
            application_method: row.application_method ?? '',
        }));
    };

    return {
        fertilizers: normalizeRows(config.fertilizers ?? []),

        get fertilizerCountLabel() {
            return `${this.fertilizers.length} jadwal pupuk`;
        },
        addFertilizer() {
            sequence += 1;
            this.fertilizers.push({
                key: `new-${Date.now()}-${sequence}`,
                id: '',
                fertilizer_name: '',
                type: 'organik',
                trigger_day: '',
                dosage: '',
                application_method: '',
            });
        },
        removeFertilizer(index) {
            this.fertilizers.splice(index, 1);
        },
    };
};
