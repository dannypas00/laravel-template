<template>
  <div :class="cn('flex flex-col gap-6', props.class)">
    <Card>
      <CardHeader class="relative">
        <CardTitle>Log in to your account</CardTitle>

        <div class="absolute -top-2 right-2">
          <DarkModeToggle />
        </div>
      </CardHeader>

      <CardContent>
        <Form :action="login.store()">
          <FieldGroup>
            <Field>
              <FieldLabel for="email">Email</FieldLabel>
              <Input
                id="email"
                name="email"
                type="email"
                placeholder="john@email.com"
                required
                tabindex="1"
              />
              <FieldError v-if="errors.email" :errors="errors.email"/>
            </Field>
            <Field>
              <div class="flex items-center">
                <FieldLabel for="password">Password</FieldLabel>
                <!-- TODO: Forgot password page -->
                <a
                  href="#"
                  class="text-muted-foreground ml-auto inline-block text-sm underline-offset-4 hover:underline"
                  tabindex="3"
                >
                  Forgot your password?
                </a>
              </div>
              <Input
                id="password"
                name="password"
                type="password"
                required
                tabindex="2"
              />
              <FieldError v-if="errors.password" :errors="errors.password"/>
            </Field>
            <Field>
              <Button type="submit">Login</Button>
              <FieldDescription class="text-center">
                Don't have an account?
                <Link :href="auth.register.url()">Sign up</Link>
              </FieldDescription>
            </Field>
          </FieldGroup>
        </Form>
      </CardContent>
    </Card>
  </div>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { cn } from '@/lib/utils';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
  Field,
  FieldDescription,
  FieldGroup,
  FieldLabel,
  FieldError,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Form, Link } from '@inertiajs/vue3';
import login from '../../../routes/login';
import auth from '../../../routes/auth';
import DarkModeToggle from '@/components/DarkModeToggle.vue';

const props = defineProps<{
  class?: HTMLAttributes['class'];
  errors: Record<string, string[]>,
}>();
</script>
