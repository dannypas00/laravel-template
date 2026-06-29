import '@inertiajs/core';

declare module '@inertiajs/core' {
  export interface InertiaConfig {
    sharedPageProps: {
      auth: { user: { id: number; name: string; icon_url: string } | null };
      appName: string;
      route: { current: string | null };
    };
    flashDataType: {
      toast?: { type: 'success' | 'error'; message: string };
    };
    errorValueType: string[];
  }
}
