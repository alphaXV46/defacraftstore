<div
    x-data="{
        toasts: [],
        add(toast) {
            toast.id = Date.now() + Math.random().toString(36).substr(2, 9);
            toast.show = true;
            this.toasts.push(toast);
            if (toast.autoDismiss !== false) {
                setTimeout(() => {
                    this.remove(toast.id);
                }, toast.duration || 5000);
            }
        },
        remove(id) {
            let index = this.toasts.findIndex(t => t.id === id);
            if (index !== -1) {
                this.toasts[index].show = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
    }"
    @toast.window="add($event.detail)"
    @if(session('success')) x-init="add({ type: 'success', message: '{{ session('success') }}' })" @endif
    @if(session('error')) x-init="add({ type: 'danger', message: '{{ session('error') }}' })" @endif
    @if(session('warning')) x-init="add({ type: 'warning', message: '{{ session('warning') }}' })" @endif
    @if(session('info')) x-init="add({ type: 'info', message: '{{ session('info') }}' })" @endif
    class="fixed bottom-5 right-5 z-toast flex flex-col gap-3 w-full max-w-sm pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.show"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-x-8 scale-95"
            x-transition:enter-end="opacity-100 translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-x-0 scale-100"
            x-transition:leave-end="opacity-0 translate-x-8 scale-95"
            class="flex items-center p-4 rounded-md shadow-soft-xl border bg-white text-dark pointer-events-auto"
            :class="{
                'border-green-200 bg-green-50 text-green-800': toast.type === 'success',
                'border-red-200 bg-red-50 text-red-800': toast.type === 'danger' || toast.type === 'error',
                'border-yellow-250 bg-yellow-50 text-yellow-800': toast.type === 'warning',
                'border-blue-200 bg-blue-50 text-blue-800': toast.type === 'info' || toast.type === 'primary',
            }"
        >
            <!-- Icon -->
            <div class="flex-shrink-0 mr-3">
                <template x-if="toast.type === 'success'">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-green-500" />
                </template>
                <template x-if="toast.type === 'danger' || toast.type === 'error'">
                    <x-heroicon-o-x-circle class="w-5 h-5 text-red-500" />
                </template>
                <template x-if="toast.type === 'warning'">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-yellow-600" />
                </template>
                <template x-if="toast.type === 'info' || toast.type === 'primary'">
                    <x-heroicon-o-information-circle class="w-5 h-5 text-blue-500" />
                </template>
            </div>

            <!-- Message -->
            <div class="flex-grow text-sm font-medium leading-5" x-text="toast.message"></div>

            <!-- Close button -->
            <button
                x-on:click="remove(toast.id)"
                type="button"
                class="flex-shrink-0 ml-3 -mr-1 -mt-1 p-1 rounded-md hover:bg-black/5 transition-all duration-200"
            >
                <x-heroicon-o-x-mark class="w-4 h-4" />
            </button>
        </div>
    </template>
</div>
