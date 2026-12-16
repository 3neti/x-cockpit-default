<script setup lang="ts">
defineProps<{
    entryNotice?: { title: string; message: string } | null;
    mobilePresentation: 'contained' | 'edge';
}>();
</script>

<template>
    <div
        class="x-experience-surface bg-background text-foreground min-h-screen"
        data-testid="cockpit-layout"
    >
        <div class="flex min-h-screen min-w-0 flex-col">
            <div class="hidden md:block">
                <slot name="header" />
            </div>

            <slot name="journeys" />

            <div
                v-if="entryNotice"
                class="mx-4 mt-3 flex items-start gap-3 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-orange-950 shadow-sm lg:mx-6 dark:border-orange-900/70 dark:bg-orange-950/30 dark:text-orange-100"
                role="status"
                data-testid="cockpit-entry-notice"
            >
                <span
                    class="mt-1 h-2 w-2 shrink-0 rounded-full bg-orange-500"
                    aria-hidden="true"
                />
                <span>
                    <strong class="font-semibold">{{
                        entryNotice.title
                    }}</strong>
                    <span class="ml-1">{{ entryNotice.message }}</span>
                </span>
            </div>

            <main
                :class="[
                    'flex-1 overflow-y-auto pb-24 md:p-4 md:pb-4 lg:p-6',
                    mobilePresentation === 'edge' ? 'p-0' : 'p-4',
                ]"
                data-testid="cockpit-workspace"
                :data-mobile-presentation="mobilePresentation"
            >
                <slot />
            </main>

            <slot name="mobile-navigation" />
            <slot name="claim-entry" />
        </div>
    </div>
</template>
