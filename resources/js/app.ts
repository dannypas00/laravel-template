import { createInertiaApp } from '@inertiajs/vue3';
import '../css/app.css';
import AuthLayout from './layouts/AuthLayout.vue';
import CreatorLayout from './layouts/CreatorLayout.vue';

createInertiaApp({
  layout: (name) => {
    switch (name.split('/')[0]) {
      case 'Creator':
        return CreatorLayout;
      case 'Auth':
        return AuthLayout;
      default:
        return null;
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
