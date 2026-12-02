<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
    user: Object,
});

const formProfile = useForm({
    nama: props.user?.nama || '',
    email: props.user?.email || '',
    no_hp: props.user?.no_hp || '',
    alamat: props.user?.alamat || '',
});

const formPassword = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const formDelete = useForm({
    password: '',
});

const confirmingUserDeletion = ref(false);

const updateProfile = () => {
    formProfile.patch('/profile', {
        preserveScroll: true,
    });
};

const updatePassword = () => {
    formPassword.put('/password', {
        preserveScroll: true,
        onSuccess: () => formPassword.reset(),
    });
};

const deleteUser = () => {
    formDelete.delete('/profile', {
        preserveScroll: true,
        onSuccess: () => { confirmingUserDeletion.value = false; },
        onFinish: () => formDelete.reset(),
    });
};
</script>

<template>
    <AppLayout title="Profil Pengguna" page-title="Pengaturan Profil Akun" page-subtitle="Perbarui informasi identitas, kata sandi, dan keamanan akun Anda">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Informasi Pribadi -->
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
                <div class="max-w-xl">
                    <h2 class="text-base font-bold text-slate-900">Informasi Pribadi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui nama pengguna dan alamat email Anda.</p>

                    <form @submit.prevent="updateProfile" class="mt-5 space-y-4">
                        <div>
                            <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengguna</label>
                            <input id="nama" 
                                   v-model="formProfile.nama" 
                                   type="text" 
                                   required 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formProfile.errors.nama" class="text-xs text-rose-600 mt-1">{{ formProfile.errors.nama }}</p>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                            <input id="email" 
                                   v-model="formProfile.email" 
                                   type="email" 
                                   required 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formProfile.errors.email" class="text-xs text-rose-600 mt-1">{{ formProfile.errors.email }}</p>
                        </div>

                        <div>
                            <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                            <input id="no_hp"
                                   v-model="formProfile.no_hp"
                                   type="text"
                                   placeholder="0812..."
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formProfile.errors.no_hp" class="text-xs text-rose-600 mt-1">{{ formProfile.errors.no_hp }}</p>
                        </div>

                        <div>
                            <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                            <textarea id="alamat"
                                      v-model="formProfile.alamat"
                                      rows="2"
                                      class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-2.5"></textarea>
                            <p v-if="formProfile.errors.alamat" class="text-xs text-rose-600 mt-1">{{ formProfile.errors.alamat }}</p>
                        </div>

                        <div class="pt-2 flex items-center gap-3">
                            <button type="submit" 
                                    :disabled="formProfile.processing"
                                    class="px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-semibold rounded-xl shadow-sm transition disabled:opacity-50">
                                {{ formProfile.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                            </button>
                            <span v-if="formProfile.recentlySuccessful" class="text-xs text-emerald-600 font-medium">Profil berhasil diperbarui.</span>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Perbarui Kata Sandi -->
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
                <div class="max-w-xl">
                    <h2 class="text-base font-bold text-slate-900">Perbarui Kata Sandi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang aman.</p>

                    <form @submit.prevent="updatePassword" class="mt-5 space-y-4">
                        <div>
                            <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                            <input id="current_password" 
                                   v-model="formPassword.current_password" 
                                   type="password" 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formPassword.errors.current_password" class="text-xs text-rose-600 mt-1">{{ formPassword.errors.current_password }}</p>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                            <input id="password" 
                                   v-model="formPassword.password" 
                                   type="password" 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formPassword.errors.password" class="text-xs text-rose-600 mt-1">{{ formPassword.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" 
                                   v-model="formPassword.password_confirmation" 
                                   type="password" 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                            <p v-if="formPassword.errors.password_confirmation" class="text-xs text-rose-600 mt-1">{{ formPassword.errors.password_confirmation }}</p>
                        </div>

                        <div class="pt-2 flex items-center gap-3">
                            <button type="submit" 
                                    :disabled="formPassword.processing"
                                    class="px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-semibold rounded-xl shadow-sm transition disabled:opacity-50">
                                {{ formPassword.processing ? 'Memperbarui...' : 'Perbarui Kata Sandi' }}
                            </button>
                            <span v-if="formPassword.recentlySuccessful" class="text-xs text-emerald-600 font-medium">Kata sandi berhasil diperbarui.</span>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hapus Akun -->
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-rose-200 shadow-sm">
                <div class="max-w-xl">
                    <h2 class="text-base font-bold text-rose-800">Hapus Akun Pengguna</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Setelah akun Anda dihapus, seluruh data dan riwayat pesanan akan dihapus secara permanen.
                    </p>

                    <div class="mt-4">
                        <button type="button" 
                                @click="confirmingUserDeletion = true" 
                                class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                            Hapus Akun Saya
                        </button>
                    </div>

                    <!-- Modal Konfirmasi Hapus Akun -->
                    <div v-if="confirmingUserDeletion" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                        <div class="flex min-h-screen items-center justify-center p-4 text-center">
                            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="confirmingUserDeletion = false"></div>

                            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-xl transition-all border border-slate-200">
                                <h3 class="text-base font-bold text-slate-900">Konfirmasi Penghapusan Akun</h3>
                                <p class="mt-2 text-xs text-slate-500">
                                    Masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.
                                </p>

                                <form @submit.prevent="deleteUser" class="mt-4 space-y-4">
                                    <div>
                                        <input v-model="formDelete.password" 
                                               type="password" 
                                               placeholder="Kata sandi akun" 
                                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-rose-500 focus:ring-rose-500 bg-slate-50 py-2 px-3">
                                        <p v-if="formDelete.errors.password" class="text-xs text-rose-600 mt-1">{{ formDelete.errors.password }}</p>
                                    </div>

                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="confirmingUserDeletion = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                :disabled="formDelete.processing"
                                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold disabled:opacity-50">
                                            {{ formDelete.processing ? 'Menghapus...' : 'Ya, Hapus Akun' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
