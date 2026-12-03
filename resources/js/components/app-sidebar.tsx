import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/react';
import { ClipboardList, LayoutGrid, Network, Ticket, Users, UsersRound } from 'lucide-react';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        url: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Fiber Cabinets',
        url: '/fiber-cabinets',
        icon: Network,
    },
    {
        title: 'Repair Tickets',
        url: '/repair-tickets',
        icon: Ticket,
    },
    {
        title: 'Repair Logs',
        url: '/repair-logs',
        icon: ClipboardList,
    },
    {
        title: 'Subscribers',
        url: '/subscribers',
        icon: Users,
    },
    {
        title: 'Technician Teams',
        url: '/technician-teams',
        icon: UsersRound,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <Link
                    href="/dashboard"
                    aria-label="Telecommunications Fiber Optic Repair Work dashboard"
                    className="flex items-center gap-2 rounded-md p-1"
                >
                    <span className="shrink-0 rounded-md bg-white p-1.5">
                        <img
                            src="/fiber-optic-logo.png"
                            alt=""
                            className="h-auto w-16 group-has-data-[collapsible=icon]/sidebar-wrapper:w-8"
                        />
                    </span>
                    <span className="text-left text-xs leading-snug font-semibold group-has-data-[collapsible=icon]/sidebar-wrapper:hidden">
                        Telecommunications Fiber Optic Repair Work
                    </span>
                </Link>
            </SidebarHeader>
            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
