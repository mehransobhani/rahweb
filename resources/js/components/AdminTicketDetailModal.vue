<!-- resources/js/components/AdminTicketDetailModal.vue -->
<template>
    <Modal
        :isOpen="isOpen"
        title="جزئیات تیکت"
        :subtitle="`شماره تیکت: #${ticket?.id || ''}`"
        size="lg"
        @close="handleClose"
    >
        <template #content>


            <!-- لودینگ -->
            <div v-if="loading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">در حال بارگذاری...</p>
            </div>

            <!-- اطلاعات تیکت -->
            <div v-else-if="ticket" class="space-y-4">
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">عنوان:</label>
                    <p class="text-gray-900">{{ ticket.title }}</p>
                </div>

                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">وضعیت:</label>
                    <span :class="getStatusClass(ticket.status)" class="inline-block">
                        {{ getStatusLabel(ticket.status) }}
                    </span>
                </div>

                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">توضیحات:</label>
                    <p class="text-gray-900 whitespace-pre-wrap">{{ ticket.description || '-' }}</p>
                </div>

                <div v-if="ticket.status=='reject_admin_1' || ticket.status=='reject_admin_2' "  class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">دلیل رد:</label>
                    <p class="text-gray-900 whitespace-pre-wrap">{{ ticket.reason || '-' }}</p>
                </div>

                <div v-if="ticket.file" class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">فایل پیوست:</label>
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                        <div>
                            <a :href="getFileUrl(ticket.file)" target="_blank" class="text-blue-600 hover:text-blue-800">
                                {{ getFileName(ticket.file) }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">تاریخ ایجاد:</label>
                    <p class="text-gray-900" dir="rtl">{{ formatDate(ticket.created_at) }}</p>
                </div>

                <div v-if="ticket.updated_at !== ticket.created_at" class="bg-gray-50 p-3 rounded-lg">
                    <label class="font-bold text-gray-700 block mb-1">آخرین بروزرسانی:</label>
                    <p class="text-gray-900" dir="ltr">{{ formatDate(ticket.updated_at) }}</p>
                </div>
                <!-- پیام خطا -->
                <div v-if="errorMessage" class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ errorMessage }}
                </div>
                <!-- دکمه‌های عملیات -->
                <div class="flex gap-3 pt-4 border-t" v-if="canActOnTicket">
                    <button
                        @click="confirmApprove"
                        :disabled="processing"
                        class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition disabled:opacity-50"
                    >
                        <span v-if="processing && actionType === 'approve'">در حال تایید...</span>
                        <span v-else>✓ تایید تیکت</span>
                    </button>

                    <button
                        @click="openRejectModal"
                        :disabled="processing"
                        class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition disabled:opacity-50"
                    >
                        <span v-if="processing && actionType === 'reject'">در حال رد...</span>
                        <span v-else>✗ رد تیکت</span>
                    </button>
                </div>
            </div>

            <div v-else class="text-center py-8 text-red-500">
                خطا در دریافت اطلاعات تیکت
            </div>
        </template>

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

    <!-- مودال رد (با دلیل اجباری) -->
    <Modal
        :isOpen="showRejectModal"
        title="رد تیکت"
        size="md"
        @close="showRejectModal = false"
    >
        <template #content>
            <div class="py-4">
                <label class="block text-gray-700 font-bold mb-2">
                    دلیل رد <span class="text-red-500">*</span>
                </label>
                <textarea
                    v-model="rejectReason"
                    placeholder="لطفاً دلیل رد تیکت را وارد کنید..."
                    class="w-full border rounded-lg p-2 text-right"
                    rows="4"
                ></textarea>
                <p v-if="rejectReasonError" class="text-red-500 text-sm mt-1">
                    وارد کردن دلیل الزامی است
                </p>
            </div>
        </template>
        <template #footer>
            <div class="flex justify-end gap-3">
                <button
                    @click="showRejectModal = false"
                    class="px-4 py-2 bg-gray-200 rounded-lg"
                >
                    انصراف
                </button>
                <button
                    @click="confirmReject"
                    :disabled="processing"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                >
                    {{ processing ? 'در حال رد...' : 'رد تیکت' }}
                </button>
            </div>
        </template>
    </Modal>
</template>

<script>
import Modal from './Modal.vue'

export default {
    name: 'AdminTicketDetailModal',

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

    emits: ['close', 'updated'],

    data() {
        return {
            ticket: null,
            loading: false,
            processing: false,
            actionType: null,
            showRejectModal: false,
            rejectReason: '',
            rejectReasonError: false,
            errorMessage: ''
        }
    },

    computed: {
        canActOnTicket() {
            if (!this.ticket) return false
            const actableStatuses = ['pending', 'accept_admin_1']
            return actableStatuses.includes(this.ticket.status)
        }
    },

    watch: {
        isOpen(newVal) {
            if (newVal && this.ticketId) {
                this.loadTicket()
            }
        }
    },

    methods: {
        async loadTicket() {
            this.loading = true
            this.ticket = null
            this.errorMessage = ''

            try {
                const response = await fetch(`/api/admin/ticket/${this.ticketId}`)
                if (!response.ok) throw new Error('خطا در دریافت اطلاعات')

                const result = await response.json()
                this.ticket = result.data || result

            } catch (error) {
                console.error('خطا:', error)
                this.errorMessage = 'خطا در دریافت اطلاعات تیکت'
            } finally {
                this.loading = false
            }
        },

        async confirmApprove() {
            this.processing = true
            this.actionType = 'approve'
            this.errorMessage = ''

            try {
                const response = await fetch(`/api/admin/ticket/${this.ticketId}/accept`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                })

                const result = await response.json()

                if (!response.ok) {
                    throw new Error(result.message || 'خطا در تایید تیکت')
                }

                // بستن مودال و اطلاع به والد برای رفرش جدول
                this.$emit('updated', {
                    action: 'accept',
                    ticketId: this.ticketId,
                    message: result.message || 'تیکت با موفقیت تایید شد'
                })

                this.handleClose()

            } catch (error) {
                console.error('خطا:', error)
                this.errorMessage = error.message || 'خطا در تایید تیکت'
            } finally {
                this.processing = false
                this.actionType = null
            }
        },

        openRejectModal() {
            this.rejectReason = ''
            this.rejectReasonError = false
            this.errorMessage = ''
            this.showRejectModal = true
        },

        async confirmReject() {
            if (!this.rejectReason.trim()) {
                this.rejectReasonError = true
                return
            }

            this.rejectReasonError = false
            this.processing = true
            this.actionType = 'reject'
            this.errorMessage = ''

            try {
                const response = await fetch(`/api/admin/ticket/${this.ticketId}/reject`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        reason: this.rejectReason
                    })
                })

                const result = await response.json()

                if (!response.ok) {
                    throw new Error(result.message || 'خطا در رد تیکت')
                }

                // بستن مودال رد
                this.showRejectModal = false

                // بستن مودال اصلی و اطلاع به والد برای رفرش جدول
                this.$emit('updated', {
                    action: 'reject',
                    ticketId: this.ticketId,
                    message: result.message || 'تیکت با موفقیت رد شد'
                })

                this.handleClose()

            } catch (error) {
                console.error('خطا:', error)
                this.errorMessage = error.message || 'خطا در رد تیکت'
            } finally {
                this.processing = false
                this.actionType = null
            }
        },

        handleClose() {
            this.errorMessage = ''
            this.showRejectModal = false
            this.$emit('close')
            this.ticket = null
        },

        getStatusLabel(status) {
            const labels = {
                'pending': 'در انتظار بررسی مدیر اول',
                'accept_admin_1': 'تایید مدیر اول - در انتظار مدیر دوم',
                'reject_admin_1': 'رد شده توسط مدیر اول',
                'accept_admin_2': 'تایید نهایی',
                'reject_admin_2': 'رد شده توسط مدیر دوم',
                'sent_to_ws': 'ارسال شده به وب سرویس'
            }
            return labels[status] || status
        },

        getStatusClass(status) {
            const classes = {
                'pending': 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium',
                'accept_admin_1': 'bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium',
                'accept_admin_2': 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium',
                'reject_admin_1': 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium',
                'reject_admin_2': 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium',
                'sent_to_ws': 'bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-medium'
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
        }
    }
}
</script>
