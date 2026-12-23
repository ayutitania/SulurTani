@extends('layouts.app')

@section('title', 'Kalender Tanam Interaktif — Sulur Tani')
@section('meta_description', 'Ubah fase pertumbuhan menjadi tanggal nyata sesuai tanggal mulai semai dan zona lahan Bali. Simpan rencana tanam dan pantau jadwal pupuk serta panen.')

@section('content')
    <div x-data="calendarPage({{ \Illuminate\Support\Js::from($calendarData) }})">
        <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <header>
                <h1 class="text-3xl font-bold tracking-tight text-text-primary sm:text-[34px] sm:leading-tight">
                    Kalender Tanam Interaktif
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-text-secondary sm:text-base">
                    Konversi fase pertumbuhan menjadi tanggal nyata sesuai tanggal mulai semai dan zona lahan Bali.
                </p>
            </header>

            {{-- Bar pengaturan rencana --}}
            <section class="mt-6 rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-5"
                     aria-labelledby="plan-settings-heading">
                <h2 id="plan-settings-heading" class="sr-only">Pengaturan rencana tanam</h2>

                <div class="grid gap-4 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
                    <div class="min-w-0">
                        <label for="plan-variety" class="mb-1.5 block text-[13px] font-semibold text-text-primary">
                            Tanaman &amp; Varietas
                        </label>
                        <div class="relative">
                            <select id="plan-variety"
                                    :value="varietySlug"
                                    @change="changeVariety($event.target.value)"
                                    class="h-12 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-4 pr-10 text-sm font-medium text-text-primary transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                @foreach ($varieties as $variety)
                                    <option value="{{ $variety['slug'] }}" @selected($variety['slug'] === $initialVarietySlug)>
                                        {{ $variety['plant_name'] }} — {{ $variety['name'] }} ({{ $variety['days'] }} hari)
                                    </option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                                 fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="plan-start-date" class="mb-1.5 block text-[13px] font-semibold text-text-primary">
                            Tanggal Mulai Semai
                        </label>
                        <div class="relative">
                            <input id="plan-start-date"
                                   type="text"
                                   inputmode="numeric"
                                   maxlength="10"
                                   autocomplete="off"
                                   placeholder="DD/MM/YYYY"
                                   x-ref="dateTextInput"
                                   :value="startDateDisplay"
                                   @input="onStartDateInput($event)"
                                   @blur="commitStartDate()"
                                   @keydown.enter.prevent="commitStartDate()"
                                   :aria-invalid="dateError ? 'true' : 'false'"
                                   :class="dateError
                                       ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                                       : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20'"
                                   class="h-12 w-full rounded-xl border bg-white pl-4 pr-11 text-sm font-medium text-text-primary transition-colors focus:outline-none focus:ring-2">
                            <button type="button"
                                    @click="openNativeDatePicker()"
                                    class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-text-secondary transition-colors hover:bg-primary-soft hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                                    aria-label="Buka pemilih tanggal mulai semai">
                                <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4M16 3v4M3.5 9.5h17" />
                                </svg>
                            </button>
                            <input type="date"
                                   x-ref="nativeDate"
                                   :value="startDate"
                                   @change="onNativeDatePicked($event.target.value)"
                                   class="pointer-events-none absolute right-2 top-1/2 h-9 w-9 -translate-y-1/2 opacity-0"
                                   tabindex="-1"
                                   aria-hidden="true">
                        </div>
                        <p x-show="dateError" x-cloak
                           class="mt-1.5 text-xs font-medium text-[#B42318]"
                           x-text="dateError"
                           role="alert"></p>
                    </div>

                    <div class="min-w-0">
                        <label for="plan-zone" class="mb-1.5 block text-[13px] font-semibold text-text-primary">
                            Zona Lahan Bali
                        </label>
                        <div class="relative">
                            <select id="plan-zone"
                                    :value="zone"
                                    @change="changeZone($event.target.value)"
                                    class="h-12 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-4 pr-10 text-sm font-medium text-text-primary transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <option value="rendah" @selected(true)>Dataran Rendah (&lt; 400 mdpl)</option>
                                <option value="tinggi">Dataran Tinggi (&ge; 400 mdpl)</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                                 fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>

                    <div class="lg:pb-0">
                        <button type="button"
                                @click="savePlan()"
                                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 lg:w-auto">
                            <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 4.75A1.75 1.75 0 0 1 7.75 3h8.5A1.75 1.75 0 0 1 18 4.75V21l-6-3.6L6 21V4.75Z" />
                                <path stroke-linecap="round" d="M12 8v5m-2.5-2.5h5" />
                            </svg>
                            <span>Simpan Rencana</span>
                        </button>
                    </div>
                </div>

                <div x-show="notice" x-cloak
                     role="status"
                     aria-live="polite"
                     class="mt-4 rounded-xl border border-primary/20 bg-primary-soft px-4 py-2.5 text-sm font-medium text-primary"
                     x-text="notice"></div>
            </section>

            {{-- Kartu ringkasan siklus & analisis musim Bali --}}
            <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
                <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
                         aria-labelledby="cycle-summary-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p id="cycle-summary-heading" class="text-[13px] font-medium text-text-secondary">Rentang Siklus Tanam</p>
                            <p class="mt-1 text-xl font-bold tracking-tight text-text-primary sm:text-2xl" x-text="cycleRangeLabel"></p>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full px-3.5 py-1.5 text-xs font-semibold"
                              :class="cycleStatus.class"
                              x-text="cycleStatus.label"></span>
                    </div>

                    <div class="mt-5 flex h-2.5 w-full overflow-hidden rounded-full bg-[#EEF2EF]" role="img"
                         :aria-label="'Proporsi fase pertumbuhan ' + (variety?.name ?? '')">
                        <template x-for="segment in phaseBarSegments" :key="segment.key">
                            <div class="h-full first:rounded-l-full last:rounded-r-full"
                                 :class="segment.barClass"
                                 :style="{ width: segment.percent + '%' }"
                                 :title="segment.name + ' · ' + segment.days + ' hari'"></div>
                        </template>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2">
                        <template x-for="segment in phaseBarSegments" :key="'legend-' + segment.key">
                            <span class="inline-flex items-center gap-2 text-[13px] font-medium text-text-secondary">
                                <span class="h-2.5 w-2.5 rounded-full" :class="segment.dotClass"></span>
                                <span x-text="segment.name"></span>
                            </span>
                        </template>
                    </div>
                </section>

                <section x-show="seasonAnalysis" class="flex items-start gap-3 rounded-2xl p-5 sm:p-6"
                         :class="seasonAnalysis?.containerClass"
                         role="status"
                         aria-live="polite">
                    <template x-if="seasonAnalysis?.tone === 'warning'">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3.5h.01M10.3 4.6 2.8 17.4A1.8 1.8 0 0 0 4.4 20h15.2a1.8 1.8 0 0 0 1.6-2.6L13.7 4.6a1.95 1.95 0 0 0-3.4 0Z" />
                        </svg>
                    </template>
                    <template x-if="seasonAnalysis?.tone !== 'warning'">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                        </svg>
                    </template>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold leading-snug" x-text="seasonAnalysis?.title"></h2>
                        <p class="mt-1.5 text-sm leading-relaxed" x-text="seasonAnalysis?.message"></p>
                        <p class="mt-2 text-xs font-medium leading-relaxed opacity-80" x-text="seasonAnalysis?.note"></p>
                    </div>
                </section>
            </div>

            {{-- Grid kalender bulanan & panel kanan --}}
            <div class="mt-5 grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_360px] xl:grid-cols-[minmax(0,1fr)_380px]">
                <section class="min-w-0 rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
                         aria-labelledby="calendar-month-heading">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <button type="button"
                                    @click="changeMonth(-1)"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                                    aria-label="Bulan sebelumnya">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 6-6 6 6 6" />
                                </svg>
                            </button>
                            <h2 id="calendar-month-heading" class="min-w-[150px] text-center text-xl font-bold tracking-tight text-text-primary sm:min-w-[180px] sm:text-2xl" x-text="viewMonthTitle"></h2>
                            <button type="button"
                                    @click="changeMonth(1)"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                                    aria-label="Bulan berikutnya">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                                </svg>
                            </button>
                        </div>

                        <button type="button"
                                @click="goToHarvestMonth()"
                                class="inline-flex items-center gap-2 rounded-full bg-accent-soft px-4 py-2.5 text-[13px] font-semibold text-phase-panen-text transition-colors hover:bg-[#F6E7C4] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4M16 3v4M3.5 9.5h17m-11.5 5 2 2 3.5-3.5" />
                            </svg>
                            <span>Ke Bulan Panen</span>
                        </button>
                    </div>

                    <div class="mt-5 grid grid-cols-7 gap-1.5 sm:gap-2.5" role="group" aria-label="Hari dalam minggu">
                        <template x-for="label in weekdayLabels" :key="label">
                            <span class="pb-1 text-center text-xs font-semibold text-text-secondary" x-text="label"></span>
                        </template>
                    </div>

                    <div class="mt-1.5 grid grid-cols-7 gap-1.5 sm:gap-2.5" role="group" aria-label="Tanggal kalender">
                        <template x-for="cell in monthCells" :key="cell.key">
                            <button type="button"
                                    :disabled="cell.empty || ! cell.inCycle"
                                    @click="cell.inCycle && selectDate(cell.iso)"
                                    :aria-label="cellAriaLabel(cell)"
                                    :aria-pressed="cell.empty ? null : (cell.isSelected ? 'true' : 'false')"
                                    class="relative flex min-h-[54px] flex-col items-start justify-between rounded-xl border-2 p-2 text-left transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 sm:min-h-[68px] sm:p-2.5"
                                    :class="cellClass(cell)">
                                <span x-show="! cell.empty"
                                      class="text-[13px] font-semibold leading-none sm:text-sm"
                                      x-text="cell.day"></span>
                                <span x-show="cell.inCycle && cell.taskTypes.length > 0"
                                      class="mt-auto flex items-center gap-1 pt-2">
                                    <template x-for="type in cell.taskTypes" :key="type">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="taskDotClass(type)"></span>
                                    </template>
                                </span>
                            </button>
                        </template>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 border-t border-[#EEF2EF] pt-4">
                        <span class="inline-flex items-center gap-2 text-[13px] font-medium text-text-secondary">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#1F5E3B]"></span>
                            <span>Jadwal Pupuk</span>
                        </span>
                        <span class="inline-flex items-center gap-2 text-[13px] font-medium text-text-secondary">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#0284C7]"></span>
                            <span>Perawatan</span>
                        </span>
                        <span class="inline-flex items-center gap-2 text-[13px] font-medium text-text-secondary">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D99B26]"></span>
                            <span>Panen</span>
                        </span>
                    </div>
                </section>

                <div class="flex min-w-0 flex-col gap-5">
                    {{-- Panel detail tanggal --}}
                    <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
                             aria-labelledby="date-detail-heading"
                             aria-live="polite">
                        <template x-if="selectedDateInfo">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-[13px] font-bold text-text-primary">
                                        <span x-text="'Hari ke-' + selectedDateInfo.dayNumber"></span>
                                        <span aria-hidden="true"> · </span>
                                        <span x-text="selectedDateInfo.dateLabel"></span>
                                    </p>
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold"
                                          :class="selectedDateInfo.meta.badge"
                                          x-text="selectedDateInfo.phase.name"></span>
                                </div>

                                <h2 id="date-detail-heading" class="mt-1.5 text-xl font-bold tracking-tight text-text-primary">
                                    <span x-text="'Fase ' + selectedDateInfo.phase.name"></span>
                                </h2>

                                <div class="mt-4 border-t border-[#EEF2EF] pt-4">
                                    <template x-if="selectedDateInfo.tasks.length > 0">
                                        <div>
                                            <div class="space-y-3">
                                                <template x-for="task in selectedDateInfo.tasks" :key="task.id">
                                                    <label class="block cursor-pointer rounded-xl border p-3.5 transition-colors focus-within:ring-2 focus-within:ring-primary/25"
                                                           :class="isTaskDone(task, selectedDateInfo.iso)
                                                               ? 'border-primary/30 bg-primary-soft/50'
                                                               : 'border-[#E2E8E4] bg-white hover:bg-surface-bg/70'">
                                                        <input type="checkbox"
                                                               class="peer sr-only"
                                                               :checked="isTaskDone(task, selectedDateInfo.iso)"
                                                               @change="toggleTask(task, selectedDateInfo.iso, $event.target.checked)">
                                                        <span class="flex items-start gap-3">
                                                            <span class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full border-2 transition-colors"
                                                                  :class="isTaskDone(task, selectedDateInfo.iso)
                                                                      ? 'border-[#1F5E3B] bg-[#1F5E3B] text-white'
                                                                      : 'border-[#C7D2CB] bg-white text-transparent'">
                                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
                                                                </svg>
                                                            </span>
                                                            <span class="min-w-0">
                                                                <span class="block text-sm font-semibold leading-snug transition-colors"
                                                                      :class="isTaskDone(task, selectedDateInfo.iso)
                                                                          ? 'text-text-secondary line-through'
                                                                          : 'text-text-primary'"
                                                                      x-text="task.title"></span>
                                                                <span class="mt-1 block text-sm leading-relaxed text-text-secondary"
                                                                      x-text="task.description"></span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </template>
                                            </div>
                                            <p class="mt-3 text-xs font-medium text-text-secondary">
                                                <span x-text="doneCountForSelectedDate()"></span>
                                                <span> dari </span>
                                                <span x-text="selectedDateInfo.tasks.length"></span>
                                                <span> tugas selesai</span>
                                            </p>
                                        </div>
                                    </template>

                                    <template x-if="selectedDateInfo.tasks.length === 0">
                                        <div class="rounded-xl border border-dashed border-[#D5DED8] bg-surface-bg/70 p-4">
                                            <p class="text-sm font-semibold text-text-primary">Tidak ada jadwal khusus hari ini</p>
                                            <p class="mt-1 text-sm leading-relaxed text-text-secondary"
                                               x-text="'Lanjutkan perawatan rutin fase ' + selectedDateInfo.phase.name + ': ' + selectedDateInfo.phase.care_guide"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="! selectedDateInfo">
                            <p class="text-sm leading-relaxed text-text-secondary">
                                Klik salah satu tanggal di dalam rentang siklus tanam untuk melihat agenda harian.
                            </p>
                        </template>
                    </section>

                    {{-- Daftar rencana tersimpan --}}
                    <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
                             aria-labelledby="saved-plans-heading">
                        <h2 id="saved-plans-heading" class="text-lg font-bold tracking-tight text-text-primary">Rencana Tersimpan</h2>

                        <p x-show="! storageAvailable" x-cloak
                           class="mt-3 rounded-xl bg-accent-soft px-3.5 py-2.5 text-xs leading-relaxed text-phase-panen-text">
                            Penyimpanan lokal browser tidak tersedia. Rencana hanya berlaku selama halaman ini terbuka.
                        </p>

                        <div x-show="plans.length === 0" class="mt-3 rounded-xl border border-dashed border-[#D5DED8] bg-surface-bg/70 px-4 py-4">
                            <p class="text-sm leading-relaxed text-text-secondary">
                                Belum ada rencana tersimpan. Atur tanaman, tanggal mulai semai, dan zona lahan lalu klik
                                <span class="font-semibold text-text-primary">Simpan Rencana</span>.
                            </p>
                        </div>

                        <div x-show="plans.length > 0" x-cloak class="mt-3.5 max-h-[340px] space-y-2.5 overflow-y-auto pr-1">
                            <template x-for="plan in plans" :key="plan.id">
                                <div class="flex items-stretch gap-1 rounded-xl border transition-colors"
                                     :class="isActivePlan(plan)
                                         ? 'border-primary bg-primary-soft'
                                         : 'border-[#E2E8E4] bg-white hover:border-primary/40'">
                                    <button type="button"
                                            @click="selectPlan(plan.id)"
                                            :aria-pressed="isActivePlan(plan).toString()"
                                            class="flex min-w-0 flex-1 items-center justify-between gap-3 rounded-xl px-3.5 py-3 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-bold"
                                                  :class="isActivePlan(plan) ? 'text-primary' : 'text-text-primary'"
                                                  x-text="planLabel(plan)"></span>
                                            <span class="mt-0.5 block truncate text-xs text-text-secondary" x-text="planMeta(plan)"></span>
                                        </span>
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 transition-colors"
                                              :class="isActivePlan(plan)
                                                  ? 'border-primary bg-primary text-white'
                                                  : 'border-[#C7D2CB] bg-white text-transparent'">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
                                            </svg>
                                        </span>
                                    </button>
                                    <button type="button"
                                            @click="deletePlan(plan.id)"
                                            :aria-label="'Hapus rencana ' + planLabel(plan)"
                                            title="Hapus rencana"
                                            class="flex w-9 shrink-0 items-center justify-center rounded-r-xl text-text-secondary transition-colors hover:bg-[#FEE2E2] hover:text-[#991B1B] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14m-9 4v6m4-6v6M9 7l.7-2.3A1 1 0 0 1 10.65 4h2.7a1 1 0 0 1 .95.7L15 7m-8 0 .8 12.1a1.5 1.5 0 0 0 1.5 1.4h5.4a1.5 1.5 0 0 0 1.5-1.4L17 7" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
