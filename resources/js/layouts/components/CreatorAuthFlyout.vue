<template>
  <DropdownMenu>
    <DropdownMenuTrigger>
      <Button variant="outline">
        <Icon icon="radix-icons:gear" class="size-[1.2rem] transition-all" />
        <span>Settings</span>
      </Button>
    </DropdownMenuTrigger>

    <DropdownMenuContent class="mb-2 ml-3" side="right">
      <DropdownMenuLabel>My account</DropdownMenuLabel>
      <DropdownMenuSeparator />

      <DropdownMenuItem as-child>
        <Link :href="logout.post().url" :method="logout.post().method" class="w-full">
          <Icon icon="radix-icons:exit" class="size-[0.8rem]" />
          Log out
        </Link>
      </DropdownMenuItem>

      <DropdownMenuLabel class="mt-2">Application theme</DropdownMenuLabel>
      <DropdownMenuSeparator />

      <DropdownMenuItem @click="colorMode = 'light'">
        <Icon icon="radix-icons:sun" class="size-[0.8rem]" />
        Light
        <Icon
          v-show="colorMode === 'light'"
          icon="radix-icons:check"
          class="ml-auto size-[0.8rem]"
        />
      </DropdownMenuItem>
      <DropdownMenuItem @click="colorMode = 'dark'">
        <Icon icon="radix-icons:moon" class="size-[0.8rem]" />
        Dark
        <Icon
          v-show="colorMode === 'dark'"
          icon="radix-icons:check"
          class="ml-auto size-[0.8rem]"
        />
      </DropdownMenuItem>
      <DropdownMenuItem @click="colorMode = 'auto'">
        <Icon icon="radix-icons:desktop" class="size-[0.8rem]" />
        System
        <Icon
          v-show="colorMode === 'auto'"
          icon="radix-icons:check"
          class="ml-auto size-[0.8rem]"
        />
      </DropdownMenuItem>
    </DropdownMenuContent>
  </DropdownMenu>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { logout } from '@/routes';
import { Icon } from '@iconify/vue';
import { Link } from '@inertiajs/vue3';
import { useColorMode } from '@vueuse/core';

const { store: colorMode } = useColorMode({ disableTransition: false });
</script>
