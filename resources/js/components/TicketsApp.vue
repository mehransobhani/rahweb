<!-- resources/js/components/TicketList.vue -->
<template>
    <div class="space-y-6">
        <h1 class="text-3xl font-bold">لیست تیکت‌ها</h1>

        <!-- جدول -->
        <table class="w-full border-collapse border border-gray-300">
            <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">ID</th>
                <th class="border p-2">عنوان</th>
                <th class="border p-2">وضعیت</th>
                <th class="border p-2">تاریخ</th>
                <th class="border p-2">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="ticket in tickets" :key="ticket.id">
                <td class="border p-2">{{ ticket.id }}</td>
                <td class="border p-2">{{ ticket.title }}</td>
                <td class="border p-2">{{ getStatusLabel(ticket.status) }}</td>
                <td class="border p-2">{{ formatDate(ticket.created_at) }}</td>
                <td class="border p-2">
                    <button
                        @click="openModal(ticket.id)"
                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
                    >
                        مشاهده جزئیات
                    </button>
                </td>
            </tr>
            <tr v-if="tickets.length === 0">
                <td colspan="5" class="border p-4 text-center text-gray-500">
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
        />
    </div>
</template>

<script>
import TicketDetailModal from './TicketDetailModal.vue'

export default {
    components: {
        TicketDetailModal
    },

    data() {
        return {
            tickets: [],
            meta: {},
            showModal: false,
            selectedTicketId: null
        }
    },

    async mounted() {
        await this.loadTickets()
    },

    methods: {
        async loadTickets(page = 1) {
            try {
                const res = await fetch(`/api/ticket?page=${page}`)
                const json = await res.json()

                this.tickets = json.data
                this.meta = json.meta
            } catch (error) {
                console.error('خطا:', error)
            }
        },

        async goToPage(page) {
            await this.loadTickets(page)
        },

        openModal(ticketId) {
            this.selectedTicketId = ticketId
            this.showModal = true
        },

        closeModal() {
            this.showModal = false
            this.selectedTicketId = null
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

        formatDate(date) {
            if (!date) return '-'
            const d = new Date(date)
            return `${d.toLocaleDateString('fa-IR')} ${d.toLocaleTimeString('fa-IR')}`
        }
    }
}
</script>
