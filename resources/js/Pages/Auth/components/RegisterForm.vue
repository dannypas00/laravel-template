<template>
  <Card>
    <CardHeader class="relative">
      <CardTitle>Register a new account</CardTitle>

      <div class="absolute -top-2 right-2">
        <DarkModeToggle />
      </div>
    </CardHeader>

    <CardContent>
      <Form :action="register.store()">
        <FieldGroup>
          <Field>
            <FieldLabel for="name">Full Name</FieldLabel>
            <Input
              id="name"
              name="name"
              type="text"
              placeholder="John Doe"
              required
            />
            <FieldError :errors="errors.name"/>
          </Field>
          <Field>
            <FieldLabel for="username">Username</FieldLabel>
            <Input
              id="username"
              name="username"
              type="text"
              placeholder="johndoe21"
              required
            />
            <FieldError :errors="errors.username"/>
          </Field>
          <Field>
            <FieldLabel for="email">Email</FieldLabel>
            <Input
              id="email"
              type="email"
              name="email"
              placeholder="john@email.com"
              required
            />
            <FieldError :errors="errors.email"/>
          </Field>
          <Field>
            <FieldLabel for="password">Password</FieldLabel>
            <Input id="password" name="password" type="password" required />
            <FieldError :errors="errors.password"/>
          </Field>
          <Field>
            <FieldLabel for="password_confirmation">Confirm Password</FieldLabel>
            <Input id="password_confirmation" name="password_confirmation" type="password" required />
            <FieldDescription>Please confirm your password.</FieldDescription>
            <FieldError :errors="errors.password_confirm"/>
          </Field>
          <FieldGroup>
            <Field>
              <Button type="submit">Create Account</Button>
              <FieldDescription class="px-6 text-center">
                Already have an account?
                <Link :href="auth.login.url()"> Sign in </Link>
              </FieldDescription>
            </Field>
          </FieldGroup>
        </FieldGroup>
      </Form>
    </CardContent>
  </Card>
</template>

<script setup lang="ts">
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
import { Link, Form } from '@inertiajs/vue3';
import register from '../../../routes/register';
import auth from '../../../routes/auth';
import DarkModeToggle from '@/components/DarkModeToggle.vue';
import type { HTMLAttributes } from 'vue';

const props = defineProps<{
  class?: HTMLAttributes['class'];
  errors: Record<string, string[]>,
}>();
</script>
