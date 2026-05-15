<!-- resources/js/components/TicketDetailModal.vue -->
<template>
    <Modal
        :isOpen="isOpen"
        title="جزئیات تیکت"
        :subtitle="`شماره تیکت: #${ticket?.id || ''}`"
        size="lg"
        @close="handleClose"
    >
        <!-- محتوای مودال -->
        <template #content>
            <!-- لودینگ -->
            <div v-if="loading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">در حال بارگذاری...</p>
            </div>

            <!-- اطلاعات تیکت -->
            <div v-else-if="ticket" class="space-y-4">
                <!-- عنوان -->
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">عنوان:</label>
                    <p class="text-gray-900">{{ ticket.title }}</p>
                </div>

                <!-- وضعیت -->
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">وضعیت:</label>
                    <span :class="getStatusClass(ticket.status)" class="inline-block">
                        {{ getStatusLabel(ticket.status) }}
                    </span>
                </div>

                <!-- توضیحات -->
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">توضیحات:</label>
                    <p class="text-gray-900 whitespace-pre-wrap">{{ ticket.description || '-' }}</p>
                </div>

                <!-- فایل پیوست -->
                <div v-if="ticket.file" class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">فایل پیوست:</label>
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                        <div>
                            <a
                                :href="getFileUrl(ticket.file)"
                                target="_blank"
                                class="text-blue-600 hover:text-blue-800"
                            >
                                {{ getFileName(ticket.file) }}
                            </a>

                        </div>
                    </div>
                </div>

                <!-- تاریخ ایجاد -->
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">تاریخ ایجاد:</label>
                    <p class="text-gray-900" dir="rtl">{{ formatDate(ticket.created_at) }}</p>
                </div>

                <!-- تاریخ بروزرسانی -->
                <div v-if="ticket.updated_at !== ticket.created_at" class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">آخرین بروزرسانی:</label>
                    <p class="text-gray-900" dir="ltr">{{ formatDate(ticket.updated_at) }}</p>
                </div>
            </div>

            <!-- خطا -->
            <div v-else class="text-center py-8 text-red-500">
                خطا در دریافت اطلاعات تیکت
            </div>
        </template>

        <!-- فوتر مودال -->
        <template #footer>
            <div class="flex justify-end gap-3">
                <button
                    @click="handleClose"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition"
                >
                    بستن
                </button>
            </div>
        </template>
    </Modal>
</template>

<script>
import Modal from './Modal.vue'

export default {
    name: 'TicketDetailModal',

    components: {
        Modal
    },

    props: {
        isOpen: {
            type: Boolean,
            default: false
        },
        ticketId: {
            type: [Number, String],
            default: null
        }
    },

    emits: ['close'],

    data() {
        return {
            ticket: null,
            loading: false
        }
    },

    watch: {
        isOpen(newVal) {
            if (newVal && this.ticketId) {
                this.loadTicket()
            }
        },
        ticketId(newVal) {
            if (this.isOpen && newVal) {
                this.loadTicket()
            }
        }
    },

    methods: {
// resources/js/components/TicketDetailModal.vue
        async loadTicket() {
            this.loading = true
            this.ticket = null

            try {
                const response = await fetch(`/api/ticket/${this.ticketId}`)
                if (!response.ok) throw new Error('خطا در دریافت اطلاعات')

                const result = await response.json()

                // اصلاح اینجا: داده‌ها داخل result.data هستند
                this.ticket = result.data || result  // اگر data داشت ازش استفاده کن

                // برای دیباگ - ببین چه چیزی دریافت شده
                console.log('Received data:', result)
                console.log('Ticket data:', this.ticket)

            } catch (error) {
                console.error('خطا:', error)
            } finally {
                this.loading = false
            }
        },
        handleClose() {
            this.$emit('close')
            this.ticket = null
        },

        getStatusLabel(status) {
            const labels = {
                'pending': 'در انتظار بررسی',
                'accept_admin_1': 'تایید شده توسط ادمین اول',
                'reject_admin_1': 'رد شده توسط ادمین اول',
                'accept_admin_2': 'تایید شده توسط ادمین دوم',
                'reject_admin_2': 'رد شده توسط ادمین دوم'
            }
            return labels[status] || status
        },

        getStatusClass(status) {
            const classes = {
                'pending': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium',
                'accept_admin_1': 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium',
                'accept_admin_2': 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium',
                'reject_admin_1': 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium',
                'reject_admin_2': 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium'
            }
            return classes[status] || 'bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium'
        },

        formatDate(date) {
            if (!date) return '-'
            const d = new Date(date)
            return `${d.toLocaleDateString('fa-IR')} ${d.toLocaleTimeString('fa-IR')}`
        },

        getFileUrl(filePath) {
            return `/storage/${filePath}`
        },

        getFileName(filePath) {
            if (!filePath) return ''
            return filePath.split('/').pop()
        },
    }
}
</script>
