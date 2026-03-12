{{--
  Meeting Cost Calculator — fully client-side Alpine.js tool.
  No server round-trip. All cost logic runs in the browser.
--}}
<div
    x-data="meetingCostCalculator()"
    x-cloak
    class="space-y-6"
>
    {{-- Context strip --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Meeting cost calculator</p>
            <p class="mt-1 text-sm text-gray-600">Reality-check how expensive that recurring Zoom really is.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs text-amber-900">
            <span class="inline-flex h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
            <span>This meeting could have been an email.</span>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Attendees --}}
            <div>
                <label for="mc-attendees" class="block text-sm font-medium text-gray-700 mb-1">
                    Attendees
                </label>
                <input
                    type="number"
                    id="mc-attendees"
                    min="1"
                    step="1"
                    x-model.number="attendees"
                    @input="recalculate()"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="e.g. 6"
                />
                <p class="mt-1.5 text-xs text-gray-500">Total number of people in the meeting.</p>
            </div>

            {{-- Average pay --}}
            <div>
                <label for="mc-salary" class="block text-sm font-medium text-gray-700 mb-1">
                    <span x-text="payType === 'annual' ? 'Average salary (per year)' : 'Average day rate'"></span>
                </label>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <select
                        x-model="currency"
                        @change="recalculate()"
                        class="border-0 border-r border-gray-200 bg-gray-50 pl-3 pr-8 py-2.5 text-sm text-gray-700 focus:ring-0 appearance-none bg-no-repeat bg-[length:0.75rem_0.75rem] bg-[right_0.4rem_center]"
                        style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E&quot;);"
                        aria-label="Currency"
                    >
                        <option value="£">£ GBP</option>
                        <option value="€">€ EUR</option>
                        <option value="$">$ USD</option>
                    </select>
                    <input
                        type="number"
                        id="mc-salary"
                        min="0"
                        :step="payType === 'annual' ? '1000' : '50'"
                        x-model.number="salary"
                        @input="recalculate()"
                        class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                        :placeholder="payType === 'annual' ? 'e.g. 55000' : 'e.g. 500'"
                    />
                </div>
                {{-- Pay type toggle --}}
                <div class="mt-2 flex items-center gap-1 text-xs">
                    <button
                        type="button"
                        @click="switchPayType('annual')"
                        class="px-2 py-0.5 rounded-full border transition-colors"
                        :class="payType === 'annual' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
                    >Salaried</button>
                    <button
                        type="button"
                        @click="switchPayType('day')"
                        class="px-2 py-0.5 rounded-full border transition-colors"
                        :class="payType === 'day' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
                    >Contractor (day rate)</button>
                </div>
            </div>

            {{-- Duration --}}
            <div>
                <label for="mc-duration" class="block text-sm font-medium text-gray-700 mb-1">
                    Duration
                </label>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <input
                        type="number"
                        id="mc-duration"
                        min="1"
                        step="5"
                        x-model.number="duration"
                        @input="recalculate()"
                        class="block w-full min-w-0 border-0 px-3 py-2.5 text-sm focus:ring-0"
                        placeholder="e.g. 60"
                    />
                    <select
                        x-model="durationUnit"
                        @change="recalculate()"
                        class="border-0 border-l border-gray-200 bg-gray-50 pl-3 pr-8 py-2.5 text-sm text-gray-700 focus:ring-0 appearance-none bg-no-repeat bg-[length:0.75rem_0.75rem] bg-[right_0.4rem_center] shrink-0"
                        style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E&quot;);"
                    >
                        <option value="minutes">Minutes</option>
                        <option value="hours">Hours</option>
                    </select>
                </div>
                <p class="mt-1.5 text-xs text-gray-500">How long the meeting runs.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-4 border-t border-dashed border-gray-200 items-center">
            {{-- Weeks per year (salaried) / Hours per day (contractor) --}}
            <div>
                <template x-if="payType === 'annual'">
                    <div>
                        <label for="mc-weeks" class="block text-sm font-medium text-gray-700 mb-1">
                            Working weeks per year
                        </label>
                        <input
                            type="number"
                            id="mc-weeks"
                            min="1"
                            max="52"
                            step="1"
                            x-model.number="weeksPerYear"
                            @input="recalculate()"
                            class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        />
                        <p class="mt-1.5 text-xs text-gray-500">Used to convert salary to hourly rate (default 48).</p>
                    </div>
                </template>
                <template x-if="payType === 'day'">
                    <div>
                        <label for="mc-hours-day" class="block text-sm font-medium text-gray-700 mb-1">
                            Hours per day
                        </label>
                        <input
                            type="number"
                            id="mc-hours-day"
                            min="1"
                            max="24"
                            step="0.5"
                            x-model.number="hoursPerDay"
                            @input="recalculate()"
                            class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        />
                        <p class="mt-1.5 text-xs text-gray-500">Working hours in a standard day (default 7.5).</p>
                    </div>
                </template>
            </div>

            {{-- Toggle breakdown --}}
            <div class="flex items-center gap-3 md:justify-center">
                <button
                    type="button"
                    role="switch"
                    :aria-checked="showBreakdown"
                    @click="showBreakdown = !showBreakdown"
                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
                    :class="showBreakdown ? 'bg-emerald-500' : 'bg-gray-300'"
                >
                    <span
                        class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                        :class="showBreakdown ? 'translate-x-5' : 'translate-x-0'"
                    ></span>
                </button>
                <span class="text-sm text-gray-700 font-medium">Show detailed breakdown</span>
            </div>
        </div>
    </div>

    {{-- Result --}}
    <template x-if="hasValidInput">
        <div class="space-y-5">
            <div class="bg-slate-950 text-slate-50 rounded-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-70 pointer-events-none"
                     style="background-image: radial-gradient(circle at 0% 0%, rgba(56,189,248,.15), transparent 55%), radial-gradient(circle at 100% 100%, rgba(107,114,128,.35), transparent 55%);">
                </div>
                <div class="relative p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1.5">Estimated cost</p>
                        <p class="text-2xl sm:text-3xl font-semibold tracking-tight">
                            <span x-text="headline"></span>
                        </p>
                        <p class="mt-2 text-xs text-slate-300" x-text="subtitle"></p>
                    </div>
                    <div class="flex flex-col items-stretch sm:items-end gap-2">
                        <button
                            type="button"
                            @click="copyHeadline()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-500/60 bg-slate-900/60 text-xs px-3 py-1.5 text-slate-50 hover:bg-slate-800 transition-colors"
                            x-text="copyHeadlineFeedback"
                        ></button>
                        <button
                            type="button"
                            @click="copySummary()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full bg-emerald-400 text-slate-900 text-xs px-3 py-1.5 font-medium hover:bg-emerald-300 transition-colors"
                            x-text="copySummaryFeedback"
                        ></button>
                    </div>
                </div>
            </div>

            <template x-if="showBreakdown">
                <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4 text-sm text-gray-700">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Per person</p>
                            <p class="font-semibold text-gray-900" x-text="perPersonLabel"></p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Total hourly burn</p>
                            <p class="font-semibold text-gray-900" x-text="hourlyBurnLabel"></p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Time</p>
                            <p class="font-semibold text-gray-900" x-text="durationLabel"></p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">
                        <template x-if="payType === 'annual'">
                            <span>
                                Rough estimate assuming
                                <span x-text="weeksPerYear + ' working weeks/year'"></span>
                                and a standard 5-day week. For teams with very different salaries, use a higher or lower average.
                            </span>
                        </template>
                        <template x-if="payType === 'day'">
                            <span>
                                Rough estimate assuming a <span x-text="hoursPerDay + '-hour'"></span> working day. For teams with mixed salaried and contract staff, run the calculator twice and add the totals.
                            </span>
                        </template>
                    </p>
                </div>
            </template>
        </div>
    </template>

    {{-- Empty / invalid state --}}
    <template x-if="!hasValidInput">
        <div class="text-center py-8 text-gray-400 text-sm rounded-xl border border-dashed border-gray-200 bg-gray-50">
            Plug in how many people, roughly what they earn, and how long the meeting runs to see the true cost.
        </div>
    </template>
</div>

@push('scripts')
<script>
function meetingCostCalculator() {
    return {
        attendees: 4,
        salary: 55000,
        currency: '£',
        payType: 'annual',    // 'annual' or 'day'
        duration: 60,
        durationUnit: 'minutes',
        weeksPerYear: 48,
        hoursPerDay: 7.5,
        showBreakdown: true,

        totalCost: 0,
        perPersonCost: 0,
        perHourBurn: 0,

        copyHeadlineFeedback: 'Copy "This meeting cost\u2026"',
        copySummaryFeedback: 'Copy Slack-ready summary',

        init() {
            this.recalculate();
        },

        get hasValidInput() {
            if (this.attendees <= 0 || this.salary <= 0 || this.duration <= 0) return false;
            return this.payType === 'day' ? this.hoursPerDay > 0 : this.weeksPerYear > 0;
        },

        get hours() {
            if (!this.duration || this.duration <= 0) return 0;
            return this.durationUnit === 'hours'
                ? this.duration
                : this.duration / 60;
        },

        get hourlyRatePerPerson() {
            if (this.payType === 'day') {
                if (this.hoursPerDay <= 0) return 0;
                return this.salary / this.hoursPerDay;
            }
            if (this.weeksPerYear <= 0) return 0;
            const hoursPerWeek = 37.5;
            return this.salary / (this.weeksPerYear * hoursPerWeek);
        },

        switchPayType(type) {
            if (this.payType === type) return;
            this.payType = type;
            this.salary = type === 'annual' ? 55000 : 500;
            this.recalculate();
        },

        get headline() {
            if (!this.hasValidInput) return '';
            const rounded = Math.round(this.totalCost);
            const value = rounded.toLocaleString(undefined, { maximumFractionDigits: 0 });
            return `This meeting cost ${this.currency}${value}`;
        },

        get subtitle() {
            if (!this.hasValidInput) return '';
            const peopleLabel = this.attendees === 1 ? 'person' : 'people';
            const minutes = this.hours * 60;
            const niceMinutes = minutes % 60 === 0 ? minutes : Math.round(minutes);
            const durationLabel = niceMinutes === 60
                ? 'a 1-hour meeting'
                : niceMinutes % 60 === 0
                    ? `a ${niceMinutes / 60}-hour meeting`
                    : `a ${niceMinutes}-minute meeting`;

            const payLabel = this.payType === 'day'
                ? `an average day rate of ${this.currency}${this.salary.toLocaleString()}/day`
                : `an average salary of ${this.currency}${this.salary.toLocaleString()}/year`;

            return `${this.attendees} ${peopleLabel} \u00d7 ${durationLabel} at ${payLabel}.`;
        },

        get perPersonLabel() {
            if (!this.hasValidInput) return '';
            const value = this.perPersonCost.toFixed(2);
            return `${this.currency}${value} per person`;
        },

        get hourlyBurnLabel() {
            if (!this.hasValidInput) return '';
            const value = this.perHourBurn.toFixed(2);
            return `${this.currency}${value} per hour for the group`;
        },

        get durationLabel() {
            if (!this.hasValidInput) return '';
            const hours = this.hours;
            if (hours === 1) return '1 hour';
            if (hours < 1) {
                const mins = Math.round(hours * 60);
                return `${mins} min`;
            }
            if (hours % 1 === 0) {
                return `${hours} hours`;
            }
            return `${hours.toFixed(1)} hours`;
        },

        recalculate() {
            if (!this.hasValidInput) {
                this.totalCost = 0;
                this.perPersonCost = 0;
                this.perHourBurn = 0;
                return;
            }

            const hours = this.hours;
            const ratePerPerson = this.hourlyRatePerPerson;
            const perPersonMeetingCost = ratePerPerson * hours;
            const total = perPersonMeetingCost * this.attendees;

            this.totalCost = total;
            this.perPersonCost = perPersonMeetingCost;
            this.perHourBurn = ratePerPerson * this.attendees;
        },

        copyHeadline() {
            if (!this.hasValidInput || !navigator.clipboard) return;
            navigator.clipboard.writeText(this.headline).then(() => {
                this.copyHeadlineFeedback = 'Copied!';
                setTimeout(() => { this.copyHeadlineFeedback = 'Copy "This meeting cost\u2026"'; }, 2000);
            });
        },

        copySummary() {
            if (!this.hasValidInput || !navigator.clipboard) return;
            const minutes = Math.round(this.hours * 60);
            const peopleLabel = this.attendees === 1 ? 'person' : 'people';
            const totalRounded = Math.round(this.totalCost).toLocaleString(undefined, { maximumFractionDigits: 0 });
            const summary = `This ${minutes}-minute meeting with ${this.attendees} ${peopleLabel} just cost roughly ${this.currency}${totalRounded}.`;

            navigator.clipboard.writeText(summary).then(() => {
                this.copySummaryFeedback = 'Summary copied!';
                setTimeout(() => { this.copySummaryFeedback = 'Copy Slack-ready summary'; }, 2000);
            });
        },
    };
}
</script>
@endpush
