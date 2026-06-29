import MainLayout from '@/layouts/MainLayout.vue';
import { createInertiaApp } from '@inertiajs/vue3';
import '../css/app.css';
import AuthLayout from './layouts/AuthLayout.vue';

void createInertiaApp({
  layout: (name) => {
    switch (name.split('/')[0]) {
      case 'Auth':
        return AuthLayout;
      default:
        return MainLayout;
    }
  },
  defaults: {
    form: {
      recentlySuccessfulDuration: 5000,
    },
    prefetch: {
      cacheFor: '1m',
      hoverDelay: 150,
    },
  },
});
