declare module 'expo-router' {
  export interface RedirectProps {
    href: string;
  }

  export const Redirect: (props: RedirectProps) => any;
}

