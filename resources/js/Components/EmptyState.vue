<script setup>
defineProps({
    title: { type: String, default: 'Belum Ada Data' },
    message: { type: String, default: 'Data masih kosong atau belum ditambahkan.' },
    colspan: { type: [Number, String], default: null },
});
</script>

<template>
    <tr>
        <td :colspan="colspan" class="px-6 py-16">
            <div class="flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <p class="text-sm font-bold text-slate-700">{{ title }}</p>
                <p class="text-xs text-slate-500 mt-1 max-w-sm">{{ message }}</p>

                <div v-if="$slots.action" class="mt-4">
                    <slot name="action" />
                </div>
            </div>
        </td>
    </tr>
</template>
