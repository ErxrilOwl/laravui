import { InertiaLinkProps } from "@inertiajs/vue3";

export interface SidebarItem {
  header?: string;
  title?: string;
  icon?: any;
  to?: NonNullable<InertiaLinkProps['href']>;
  chip?: string;
  chipBgColor?: string;
  chipColor?: string;
  chipVariant?: string;
  chipIcon?: string;
  children?: SidebarItem[];
  disabled?: boolean;
  type?: string;
  subCaption?: string;
}
