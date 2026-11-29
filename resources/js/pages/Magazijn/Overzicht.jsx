import Pagination from '@/Components/Pagination';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Overzicht({ magazijnItems, pagination, sort, direction }) {
    const sortUrl = (field) =>
        route('magazijn.index', {
            sort: field,
            direction: sort === field && direction === 'asc' ? 'desc' : 'asc',
            page: 1,
        });

    const SortIcon = ({ field }) => {
        if (sort !== field)
            return <span className="ml-1 text-gray-400">↕</span>;
        return <span className="ml-1">{direction === 'asc' ? '↑' : '↓'}</span>;
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl leading-tight font-semibold text-gray-800 dark:text-gray-200">
                    Overzicht Magazijn Jamin
                </h2>
            }
        >
            <Head title="Overzicht Magazijn Jamin" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead className="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th
                                            className="cursor-pointer px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100"
                                        >
                                            <Link href={sortUrl('barcode')}>
                                                Barcode <SortIcon field="barcode" />
                                            </Link>
                                        </th>
                                        <th
                                            className="cursor-pointer px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100"
                                        >
                                            <Link href={sortUrl('naam')}>
                                                Naam <SortIcon field="naam" />
                                            </Link>
                                        </th>
                                        <th className="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-300">
                                            Verpakkingseenheid (kg)
                                        </th>
                                        <th className="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-300">
                                            Aantal Aanwezig
                                        </th>
                                        <th className="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-300">
                                            Allergeen Info
                                        </th>
                                        <th className="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-300">
                                            Leverancier Info
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    {magazijnItems.map((item) => (
                                        <tr
                                            key={item.id}
                                            className="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
                                        >
                                            <td className="px-6 py-4 font-mono text-sm whitespace-nowrap text-gray-900 dark:text-gray-100">
                                                {item.barcode}
                                            </td>
                                            <td className="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900 dark:text-gray-100">
                                                {item.naam}
                                            </td>
                                            <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-300">
                                                {item.verpakkingsEenheid}
                                            </td>
                                            <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-300">
                                                {item.aantalAanwezig !==
                                                null ? (
                                                    item.aantalAanwezig
                                                ) : (
                                                    <span className="text-gray-400 italic">
                                                        n.v.t.
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 text-center whitespace-nowrap">
                                                <Link
                                                    href={route(
                                                        'magazijn.allergeeninfo',
                                                        item.productId,
                                                    )}
                                                    className="inline-flex items-center justify-center"
                                                    title={
                                                        item.heeftAllergenen
                                                            ? 'Bekijk allergeeninformatie'
                                                            : 'Geen allergenen'
                                                    }
                                                >
                                                    {item.heeftAllergenen ? (
                                                        <span className="inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-600 transition-colors hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                strokeWidth="2"
                                                                className="h-4 w-4"
                                                                aria-hidden="true"
                                                            >
                                                                <path
                                                                    strokeLinecap="round"
                                                                    strokeLinejoin="round"
                                                                    d="M6 6l12 12M18 6L6 18"
                                                                />
                                                            </svg>
                                                        </span>
                                                    ) : (
                                                        <span className="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-green-600 transition-colors hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400 dark:hover:bg-green-900/50">
                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                strokeWidth="2"
                                                                className="h-4 w-4"
                                                                aria-hidden="true"
                                                            >
                                                                <path
                                                                    strokeLinecap="round"
                                                                    strokeLinejoin="round"
                                                                    d="M5 12l4 4L19 6"
                                                                />
                                                            </svg>
                                                        </span>
                                                    )}
                                                </Link>
                                            </td>
                                            <td className="px-6 py-4 text-center whitespace-nowrap">
                                                <Link
                                                    href={route(
                                                        'magazijn.leveringsinfo',
                                                        item.productId,
                                                    )}
                                                    className="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-600 transition-colors hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                                                    title="Bekijk leveringsinformatie"
                                                >
                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        className="h-4 w-4"
                                                        viewBox="0 0 20 20"
                                                        fill="currentColor"
                                                    >
                                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1v-1h3.05a2.5 2.5 0 014.9 0H19a1 1 0 001-1v-4a1 1 0 00-.293-.707l-3-3A1 1 0 0016 5h-2V4a1 1 0 00-1-1H3z" />
                                                    </svg>
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        <div className="p-6">
                            <Pagination
                                pagination={pagination}
                                routeName="magazijn.index"
                                routeParams={{ sort, direction }}
                            />
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
