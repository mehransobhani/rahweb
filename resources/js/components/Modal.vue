<!-- resources/js/components/Modal.vue -->
<template>
    <Teleport to="body">
        <div
            v-if="isOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            @click.self="handleBackdropClick"
        >
            <!-- پس‌زمینه تیره -->
            <div class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <!-- محتوای مودال -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl transform transition-all"
                    :class="sizeClass"
                >
                    <!-- دکمه بستن (X) -->
                    <button
                        v-if="showCloseButton"
                        @click="handleClose"
                        class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 z-10"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- هدر -->
                    <div v-if="title || $slots.header" class="border-b px-6 py-4">
                        <slot name="header">
                            <h3 class="text-lg font-semibold text-gray-900">{{ title }}</h3>
                            <p v-if="subtitle" class="text-sm text-gray-500 mt-1">{{ subtitle }}</p>
                        </slot>
                    </div>

                    <!-- محتوای اصلی -->
                    <div class="px-6 py-4" :class="{ 'max-h-[60vh] overflow-y-auto': scrollable }">
                        <slot name="content">
                            <div class="text-center text-gray-500 py-8">
                                محتوایی وجود ندارد
                            </div>
                        </slot>
                    </div>

                    <!-- فوتر -->
                    <div v-if="$slots.footer" class="border-t px-6 py-4 bg-gray-50 rounded-b-lg">
                        <slot name="footer"></slot>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script>
export default {
    name: 'Modal',

    props: {
        isOpen: {
            type: Boolean,
            default: false
        },
        title: {
            type: String,
            default: ''
        },
        subtitle: {
            type: String,
            default: ''
        },
        size: {
            type: String,
            default: 'md',
            validator: (value) => ['sm', 'md', 'lg', 'xl', 'full'].includes(value)
        },
        scrollable: {
            type: Boolean,
            default: true
        },
        showCloseButton: {
            type: Boolean,
            default: true
        },
        closeOnBackdrop: {
            type: Boolean,
            default: true
        },
        closeOnEscape: {
            type: Boolean,
            default: true
        }
    },

    emits: ['close', 'update:isOpen'],

    computed: {
        sizeClass() {
            const sizes = {
                sm: 'max-w-md',
                md: 'max-w-2xl',
                lg: 'max-w-4xl',
                xl: 'max-w-6xl',
                full: 'max-w-full mx-4'
            }
            return sizes[this.size] || sizes.md
        }
    },

    watch: {
        isOpen(newVal) {
            if (newVal) {
                document.body.style.overflow = 'hidden'
                if (this.closeOnEscape) {
                    document.addEventListener('keydown', this.handleEscape)
                }
            } else {
                document.body.style.overflow = ''
                document.removeEventListener('keydown', this.handleEscape)
            }
        }
    },

    beforeUnmount() {
        document.body.style.overflow = ''
        document.removeEventListener('keydown', this.handleEscape)
    },

    methods: {
        handleClose() {
            this.$emit('close')
            this.$emit('update:isOpen', false)
        },

        handleBackdropClick() {
            if (this.closeOnBackdrop) {
                this.handleClose()
            }
        },

        handleEscape(event) {
            if (event.key === 'Escape') {
                this.handleClose()
            }
        }
    }
}
</script>
