<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import {Head, Link} from '@inertiajs/vue3';

const props = defineProps({
    reviews: Object,
    stats: Object,
});
</script>

<template>
    <AppLayout>
        <Head title="Отзывы"/>

        <div class="w-full flex flex-col gap-6 p-5">
            <div class="bg-white border border-gray-100 rounded-full w-fit px-5 py-2 shadow-sm flex items-center gap-2">
                <span>📍</span>
                <span class="text-sm font-medium text-gray-700">Яндекс Карты</span>
            </div>

            <div class="flex flex-row gap-8 items-start">
                <div class="flex flex-col gap-5" style="width: 75%;">

                    <div v-for="review in reviews.data" :key="review.id"
                        class="bg-white transition-all duration-300 hover:translate-y-[-2px] hover:shadow-2xl border border-gray-100"
                        style="border-radius: 20px; padding: 25px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">

                        <div class="flex justify-between items-start mb-4">
                            <div class="space-y-1">
                                <div class="text-[13px] text-gray-400 font-medium">
                                    {{ new Date(review.published_at).toLocaleString('ru-RU') }}
                                    <span class="ml-2 inline-flex items-center gap-1">
                                        {{ review.branch_name }} <span class="text-[#FF4B2B]">📍</span>
                                    </span>
                                </div>
                                <div class="author flex gap-3">
                                    <div class="text-[17px] font-bold text-[#334155]">{{ review.author_name }}</div>
                                    <div class="text-[13px] text-gray-400 font-medium">{{ review.author_phone }}</div>
                                </div>
                            </div>
                            <div class="flex gap-0.5">
                                <svg v-for="i in 5" :key="i" class="w-5 h-5" viewBox="0 0 20 20">
                                    <path :fill="i <= review.rating ? '#FFD700' : '#E5E7EB'"
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-[#64748B] text-[15px] font-normal italic">"{{ review.text }}"</p>
                    </div>

                    <div v-if="reviews.links.length > 3" class="mt-8 flex justify-center gap-2">
                        <Link
                            v-for="(link, k) in reviews.links"
                            :key="k"
                            :href="link.url || '#'"
                            class="px-4 py-2 rounded-xl border text-sm font-medium transition-all"
                            :class="[
                                link.active ? 'bg-[#334155] text-white border-[#334155]' : 'bg-white text-gray-600 border-gray-100 hover:bg-gray-50',
                                !link.url ? 'opacity-50 cursor-not-allowed' : ''
                            ]"
                            v-html="link.label"
                            preserve-scroll
                        />
                    </div>
                </div>

                <div class="rating" style="width: 20%;">
                    <div class="bg-white sticky top-8 flex flex-col items-center border border-gray-100 shadow-2xl"
                        style="border-radius: 24px; padding: 40px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
                        <div class="total_rating flex gap-3 justify-center border-b pb-4 mb-4" style="font-size: 45px">
                            <div class="text-[64px] font-bold text-[#334155] leading-none">{{
                                    props.stats.average
                                }}
                            </div>
                            <div class="flex gap-1 mt-3" style="align-items: center">
                                <svg v-for="i in 5" :key="i" class="w-7 h-7" viewBox="0 0 20 20">
                                    <path :fill="i <= Math.floor(props.stats.average) ? '#FFD700' : '#E5E7EB'"
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-[15px] font-semibold text-[#64748B] w-full">
                            Всего отзывов: {{ props.stats.total }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
