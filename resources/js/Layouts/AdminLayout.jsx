import React from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { 
    HomeIcon, 
    UsersIcon, 
    LanguageIcon,
    Cog6ToothIcon,
    UserCircleIcon,
    ArrowRightOnRectangleIcon
} from '@heroicons/react/24/outline';
import Dropdown from '@/Components/Dropdown';

export default function AdminLayout({ header, children, title }) {
    const { auth } = usePage().props;
    const user = auth.user;

    const navigation = [
        { name: 'Dashboard', href: route('dashboard'), icon: HomeIcon, current: false },
        { name: 'Usuarios', href: route('admin.users.index'), icon: UsersIcon, current: false },
        { name: 'Traducciones', href: route('admin.translations.index'), icon: LanguageIcon, current: true },
    ];

    const userNavigation = [
        { name: 'Mi Perfil', href: route('profile.edit') },
        { name: 'Configuración', href: '#' },
    ];

    return (
        <div className="min-h-screen bg-gray-100">
            {title && <Head title={title} />}
            
            {/* Header */}
            <header className="bg-white shadow">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="flex h-16 justify-between">
                        <div className="flex">
                            <div className="flex flex-shrink-0 items-center">
                                <Link href={route('dashboard')} className="text-xl font-bold text-indigo-600">
                                    TicketSystem
                                </Link>
                            </div>
                            <div className="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                                {navigation.map((item) => {
                                    const isCurrent = route().current(item.href.split('/').pop());
                                    return (
                                        <Link
                                            key={item.name}
                                            href={item.href}
                                            className={`inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium ${
                                                isCurrent
                                                    ? 'border-indigo-500 text-gray-900'
                                                    : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                                            }`}
                                        >
                                            <item.icon className="mr-2 h-4 w-4" />
                                            {item.name}
                                        </Link>
                                    );
                                })}
                            </div>
                        </div>
                        <div className="hidden sm:ml-6 sm:flex sm:items-center">
                            {/* User menu */}
                            <div className="relative ml-3">
                                <Dropdown>
                                    <Dropdown.Trigger>
                                        <span className="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                className="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                <UserCircleIcon className="mr-2 h-5 w-5" />
                                                {user.first_name} {user.last_name}
                                                <svg
                                                    className="-mr-0.5 ml-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fillRule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clipRule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </Dropdown.Trigger>

                                    <Dropdown.Content>
                                        <Dropdown.Link href={route('profile.edit')}>
                                            Mi Perfil
                                        </Dropdown.Link>
                                        <Dropdown.Link href={route('logout')} method="post" as="button">
                                            <div className="flex items-center">
                                                <ArrowRightOnRectangleIcon className="mr-2 h-4 w-4" />
                                                Cerrar Sesión
                                            </div>
                                        </Dropdown.Link>
                                    </Dropdown.Content>
                                </Dropdown>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {/* Page header */}
            {header && (
                <header className="bg-white shadow">
                    <div className="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {header}
                    </div>
                </header>
            )}

            {/* Main content */}
            <main>{children}</main>
        </div>
    );
}
