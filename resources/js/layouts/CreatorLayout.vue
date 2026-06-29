<template>
  <SidebarProvider>
    <Sidebar>
      <CreatorSidebarHeader />

      <CreatorSidebarGroup />

      <SidebarFooter>
        <div class="flex justify-end">
          <CreatorAuthFlyout/>
        </div>
      </SidebarFooter>

      <SidebarRail />
    </Sidebar>

    <SidebarInset>
      <header
        class="flex h-16 shrink-0 items-center gap-2 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12"
      >
        <div class="flex w-full items-center justify-between gap-2 px-4">
          <div class="flex gap-2">
            <SidebarTrigger class="-ml-1" />

            <h1 id="page-title" class="text-xl font-semibold" />
          </div>
        </div>
      </header>
      
      <div class="p-4 pt-0">
        <slot />
      </div>
    </SidebarInset>
  </SidebarProvider>
</template>

<script setup lang="ts">
import {
  Sidebar,
  SidebarFooter,
  SidebarInset,
  SidebarProvider,
  SidebarRail,
  SidebarTrigger,
} from '@/components/ui/sidebar';
import CreatorSidebarHeader from './components/CreatorSidebarHeader.vue';
import CreatorSidebarGroup from './components/CreatorSidebarGroup.vue';
import CreatorAuthFlyout from '@/layouts/components/CreatorAuthFlyout.vue';
</script>
