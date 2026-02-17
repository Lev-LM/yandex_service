<script setup>
import { ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    yandex_link: String,
});
const pageProps = usePage();

const form = useForm({
    yandex_link: props.yandex_link || '',
});

const isImporting = ref(false);

const submit = () => {
    form.patch(route('setting.update'), {
        preserveScroll: true,
        onSuccess: () => {
            const status = pageProps.props.flash?.status;

            if (status === 'import-started') {
                isImporting.value = true;
                setTimeout(() => {
                    isImporting.value = false;
                    alert('Данные из Яндекс успешно импортированы!');
                }, 5000);
            } else if (status === 'settings-updated') {
                alert('Настройки сохранены');
            }
        },
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Настройки"/>

        <div v-if="isImporting"
            class="fixed inset-0 bg-white/80 backdrop-blur-sm z-[100] flex flex-col items-center justify-center">
            <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mb-4"></div>
            <h2 class="text-xl font-bold text-slate-800">Синхронизация с Яндекс Картами...</h2>
            <p class="text-slate-500">Это займет около 5 секунд, пожалуйста подождите</p>
        </div>

        <div :class="{ 'opacity-50 pointer-events-none': isImporting }" class="p-6">
            <div class=" mx-auto">
                <div class="rounded-2xl bg-white p-8 shadow-sm border border-gray-100">
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Подключить Яндекс</h4>
                    <p class="text-slate-500 mb-6 text-sm">
                        Укажите ссылку на Яндекс, пример:
                        <span class="text-blue-500 break-all text-xs">https://yandex.ru/maps/org/samoye_populyarnoye_kafe/1010501395/reviews/</span>
                    </p>

                    <form @submit.prevent="submit">
                        <div class="space-y-4">
                            <div>
                                <TextInput
                                    id="yandex_link"
                                    type="url"
                                    class="block w-full border-gray-200 focus:ring-blue-500 rounded-xl"
                                    v-model="form.yandex_link"
                                    placeholder="Вставьте ссылку на отзывы..."
                                    required
                                    autofocus
                                />
                                <InputError class="mt-2" :message="form.errors.yandex_link"/>
                            </div>

                            <div class="flex items-center justify-start">
                                <PrimaryButton
                                    :class="{ 'opacity-25': form.processing }"
                                    class="bg-blue-600 hover:bg-blue-700 py-3 px-6 rounded-xl transition-all"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
