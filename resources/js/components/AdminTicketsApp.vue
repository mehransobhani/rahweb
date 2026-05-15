<!-- resources/js/components/TicketList.vue -->
<template>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold">لیست تیکت‌ها</h1>

            <!-- دکمه تایید گروهی -->
            <button
                v-if="selectedTickets.length > 0"
                @click="bulkApprove"
                :disabled="bulkProcessing"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition disabled:opacity-50 flex items-center gap-2"
            >
                <span v-if="bulkProcessing" class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span>
                <span>✓ تایید گروهی ({{ selectedTickets.length }})</span>
            </button>
        </div>

        <!-- پیام خطا -->
        <div v-if="errorMessage" class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ errorMessage }}
        </div>

        <!-- پیام موفقیت -->
        <div v-if="successMessage" class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ successMessage }}
        </div>

        <!-- جدول -->
        <table class="w-full border-collapse border border-gray-300">
            <thead>
            <tr class="bg-gray-100">
                <th class="border p-2 w-10">
                    <input
                        type="checkbox"
                        :checked="isAllSelected"
                        @change="toggleSelectAll"
                        class="w-4 h-4 cursor-pointer"
                    >
                </th>
                <th class="border p-2">ID</th>
                <th class="border p-2">عنوان</th>
                <th class="border p-2">وضعیت</th>
                <th class="border p-2">تاریخ</th>
                <th class="border p-2">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="ticket in tickets" :key="ticket.id" :class="{ 'bg-blue-50': isSelected(ticket.id) }">
                <td class="border p-2 text-center">
                    <input
                        type="checkbox"
                        :value="ticket.id"
                        v-model="selectedTickets"
                        :disabled="!canSelect(ticket)"
                        class="w-4 h-4 cursor-pointer"
                        :class="{ 'opacity-50 cursor-not-allowed': !canSelect(ticket) }"
                    >
                </td>
                <td class="border p-2">{{ ticket.id }}</td>
                <td class="border p-2">{{ ticket.title }}</td>
                <td class="border p-2">
                        <span :class="getStatusClass(ticket.status)">
                            {{ getStatusLabel(ticket.status) }}
                        </span>
                </td>
                <td class="border p-2">{{ formatDate(ticket.created_at) }}</td>
                <td class="border p-2">
                    <button
                        @click="openModal(ticket.id)"
                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm"
                    >
                        مشاهده جزئیات
                    </button>
                </td>
            </tr>
            <tr v-if="tickets.length === 0">
                <td colspan="6" class="border p-4 text-center text-gray-500">
                    هیچ تیکتی یافت نشد
                </td>
            </tr>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="flex gap-2 mt-4">
            <button
                @click="goToPage(meta.current_page - 1)"
                :disabled="meta.current_page <= 1"
                class="px-3 py-1 bg-slate-200 rounded disabled:bg-gray-100 disabled:cursor-not-allowed cursor-pointer"
            >
                قبلی
            </button>
            <span class="px-3 py-1 bg-gray-50">
                صفحه {{ meta.current_page }} از {{ meta.last_page }}
            </span>
            <button
                @click="goToPage(meta.current_page + 1)"
                :disabled="meta.last_page <= meta.current_page"
                class="px-3 py-1 bg-slate-200 rounded disabled:bg-gray-100 disabled:cursor-not-allowed cursor-pointer"
            >
                بعدی
            </button>
        </div>

        <!-- مودال جزئیات تیکت -->
        <TicketDetailModal
            :isOpen="showModal"
            :ticketId="selectedTicketId"
            @close="closeModal"
            @updated="onTicketUpdated"
        />
    </div>
</template>

<script>
import TicketDetailModal from './AdminTicketDetailModal.vue'

export default {
    components: {
        TicketDetailModal
    },

    data() {
        return {
            tickets: [],
            meta: {},
            showModal: false,
            selectedTicketId: null,
            selectedTickets: [], // آرایه برای ذخیره IDهای انتخاب شده
            bulkProcessing: false,
            errorMessage: '',
            successMessage: ''
        }
    },

    computed: {
        // بررسی اینکه آیا همه تیکت‌های قابل انتخاب انتخاب شده‌اند
        isAllSelected() {
            const selectableTickets = this.tickets.filter(t => this.canSelect(t))
            return selectableTickets.length > 0 &&
                selectableTickets.every(t => this.selectedTickets.includes(t.id))
        }
    },

    async mounted() {
        await this.loadTickets()
    },

    methods: {
        async loadTickets(page = 1) {
            try {
                const res = await fetch(`/api/admin/ticket?page=${page}`)
                const json = await res.json()

                this.tickets = json.data
                this.meta = json.meta

                // پاک کردن انتخاب‌ها بعد از لود مجدد
                this.selectedTickets = []
                this.clearMessages()
            } catch (error) {
                console.error('خطا:', error)
                this.errorMessage = 'خطا در دریافت لیست تیکت‌ها'
            }
        },

        async goToPage(page) {
            await this.loadTickets(page)
        },

        // بررسی اینکه آیا تیکت قابل انتخاب است
        canSelect(ticket) {
            // فقط تیکت‌های با وضعیت pending یا accept_admin_1 قابل انتخاب هستند
            return ['pending', 'accept_admin_1'].includes(ticket.status)
        },

        // بررسی اینکه آیا تیکت انتخاب شده است
        isSelected(ticketId) {
            return this.selectedTickets.includes(ticketId)
        },

        // انتخاب/عدم انتخاب همه
        toggleSelectAll(event) {
            if (event.target.checked) {
                // انتخاب همه تیکت‌های قابل انتخاب
                const selectableIds = this.tickets
                    .filter(t => this.canSelect(t))
                    .map(t => t.id)
                this.selectedTickets = selectableIds
            } else {
                // خالی کردن انتخاب‌ها
                this.selectedTickets = []
            }
        },

        // تایید گروهی
        async bulkApprove() {
            if (this.selectedTickets.length === 0) {
                this.errorMessage = 'هیچ تیکتی برای تایید انتخاب نشده است'
                return
            }

            this.bulkProcessing = true
            this.clearMessages()

            try {
                const response = await fetch('/api/admin/ticket/bulk-accept', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        ticket_ids: this.selectedTickets
                    })
                })

                const result = await response.json()

                if (!response.ok) {
                    throw new Error(result.message || 'خطا در تایید گروهی')
                }

                // نمایش پیام موفقیت
                if (result.success_count > 0) {
                    this.successMessage = `${result.success_count} تیکت با موفقیت تایید شد`
                }

                // نمایش خطاهای تکی
                if (result.failures && result.failures.length > 0) {
                    this.errorMessage = `${result.failures.length} تیکت تایید نشد: ${result.failures.map(f => `#${f.id} (${f.error})`).join(', ')}`
                }

                // رفرش جدول
                await this.loadTickets(this.meta.current_page)

                // پاک کردن انتخاب‌ها
                this.selectedTickets = []

                // پاک کردن پیام‌ها بعد از 5 ثانیه
                setTimeout(() => {
                    this.clearMessages()
                }, 5000)

            } catch (error) {
                console.error('خطا:', error)
                this.errorMessage = error.message || 'خطا در تایید گروهی'
            } finally {
                this.bulkProcessing = false
            }
        },

        openModal(ticketId) {
            this.selectedTicketId = ticketId
            this.showModal = true
        },

        closeModal() {
            this.showModal = false
            this.selectedTicketId = null
        },

        // وقتی یک تیکت از داخل مودال تایید/رد شد
        async onTicketUpdated({ action, ticketId, message }) {
            // رفرش جدول
            await this.loadTickets(this.meta.current_page)

            // نمایش پیام
            this.successMessage = message
            setTimeout(() => {
                this.successMessage = ''
            }, 3000)
        },

        clearMessages() {
            this.errorMessage = ''
            this.successMessage = ''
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
        }
    }
}
</script>
