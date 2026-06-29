<template>
  <SidebarContent>
    <SidebarGroup>
      <SidebarGroupLabel>Main</SidebarGroupLabel>
      <SidebarGroupContent>
        <SidebarMenu>
          <SidebarMenuItem v-for="(value, label) in routeMap" :key="label">
            <SidebarMenuButton
              as-child
              :is-active="
                Boolean($page.props.route.current?.match(value.match))
              "
            >
              <Link :href="value.route.url">
                <component :is="value.icon" />
                <span>{{ label }}</span>
              </Link>
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarGroupContent>
    </SidebarGroup>
  </SidebarContent>
</template>

<script setup lang="ts">
import {
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from '@/components/ui/sidebar';
import { Home, type LucideIcon } from '@lucide/vue';
import web from '@/routes/web';
import { Link } from '@inertiajs/vue3';
import type { RouteDefinition } from '@/wayfinder';

const routeMap: Record<
  string,
  { match: RegExp; route: RouteDefinition<'get'>; icon: LucideIcon }
> = {
  Home: {
    match: /web\.home.*/,
    route: web.home.get(),
    icon: Home,
  },
};
</script>
