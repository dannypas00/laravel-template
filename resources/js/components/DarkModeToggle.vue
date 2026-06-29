<template>
  <DropdownMenu>
    <DropdownMenuTrigger as-child>
      <Button variant="outline">
        <Icon
          icon="radix-icons:moon"
          class="h-[1.2rem] w-[1.2rem] scale-100 rotate-0 transition-all dark:scale-0 dark:-rotate-90"
        />
        <Icon
          icon="radix-icons:sun"
          class="absolute h-[1.2rem] w-[1.2rem] scale-0 rotate-90 transition-all dark:scale-100 dark:rotate-0"
        />
        <span class="sr-only">Toggle theme</span>
      </Button>
    </DropdownMenuTrigger>
    <DropdownMenuContent align="end">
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
import { Icon } from '@iconify/vue';
import { useColorMode } from '@vueuse/core';
import { Button } from '@/components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

// Pass { disableTransition: false } to enable transitions
const { store: colorMode } = useColorMode({ disableTransition: false });
</script>
