{{-- Componente Datepicker con Alpine.js --}}
@props([
    'label' => '',
    'name' => '',
    'placeholder' => 'Seleccionar fecha',
    'value' => '',
])

<div x-data="{
    open: false,
    selectedDate: '{{ $value }}',
    currentMonth: new Date().getMonth(),
    currentYear: new Date().getFullYear(),

    get monthName() {
        const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        return months[this.currentMonth];
    },

    previousMonth() {
        if (this.currentMonth === 0) {
            this.currentMonth = 11;
            this.currentYear--;
        } else {
            this.currentMonth--;
        }
    },

    nextMonth() {
        if (this.currentMonth === 11) {
            this.currentMonth = 0;
            this.currentYear++;
        } else {
            this.currentMonth++;
        }
    },

    selectDate(day) {
        const date = new Date(this.currentYear, this.currentMonth, day);
        this.selectedDate = date.toISOString().split('T')[0];
        this.open = false;
    },

    get formattedDate() {
        if (!this.selectedDate) return '{{ $placeholder }}';
        const date = new Date(this.selectedDate + 'T00:00:00');
        return date.toLocaleDateString('es-ES', { day: '2-digit', month: 'long', year: 'numeric' });
    },

    getDaysInMonth() {
        return new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
    },

    getFirstDayOfMonth() {
        return new Date(this.currentYear, this.currentMonth, 1).getDay();
    }
}" class="relative">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }}
        </label>
    @endif

    {{-- Input visible --}}
    <div class="relative">
        <input
            type="text"
            x-model="formattedDate"
            @click="open = !open"
            readonly
            class="block w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg cursor-pointer focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors duration-200 bg-white"
        >
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <i class="fas fa-calendar-alt text-gray-400"></i>
        </div>
    </div>

    {{-- Input oculto para el formulario --}}
    <input type="hidden" name="{{ $name }}" x-model="selectedDate">

    {{-- Calendar dropdown --}}
    <div
        x-show="open"
        @click.away="open = false"
        x-transition
        class="absolute z-50 mt-2 bg-white rounded-xl shadow-xl border border-gray-200 p-4 w-80"
        style="display: none;"
    >
        {{-- Header del calendario --}}
        <div class="flex items-center justify-between mb-4">
            <button
                type="button"
                @click="previousMonth()"
                class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200"
            >
                <i class="fas fa-chevron-left text-gray-600"></i>
            </button>

            <div class="text-center">
                <span class="font-semibold text-gray-900" x-text="monthName"></span>
                <span class="text-gray-600" x-text="currentYear"></span>
            </div>

            <button
                type="button"
                @click="nextMonth()"
                class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200"
            >
                <i class="fas fa-chevron-right text-gray-600"></i>
            </button>
        </div>

        {{-- Días de la semana --}}
        <div class="grid grid-cols-7 gap-1 mb-2">
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Dom</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Lun</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Mar</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Mié</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Jue</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Vie</div>
            <div class="text-center text-xs font-semibold text-gray-600 py-2">Sáb</div>
        </div>

        {{-- Días del mes --}}
        <div class="grid grid-cols-7 gap-1">
            <template x-for="blank in getFirstDayOfMonth()" :key="'blank-' + blank">
                <div class="text-center py-2"></div>
            </template>

            <template x-for="day in getDaysInMonth()" :key="day">
                <button
                    type="button"
                    @click="selectDate(day)"
                    class="text-center py-2 rounded-lg hover:bg-primary-100 transition-colors duration-200"
                    :class="{
                        'bg-primary-600 text-white hover:bg-primary-700': selectedDate === new Date(currentYear, currentMonth, day).toISOString().split('T')[0],
                        'text-gray-700': selectedDate !== new Date(currentYear, currentMonth, day).toISOString().split('T')[0]
                    }"
                    x-text="day"
                ></button>
            </template>
        </div>

        {{-- Botón hoy --}}
        <div class="mt-4 pt-4 border-t border-gray-200">
            <button
                type="button"
                @click="currentMonth = new Date().getMonth(); currentYear = new Date().getFullYear(); selectDate(new Date().getDate())"
                class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium text-gray-700 transition-colors duration-200"
            >
                Hoy
            </button>
        </div>
    </div>
</div>
