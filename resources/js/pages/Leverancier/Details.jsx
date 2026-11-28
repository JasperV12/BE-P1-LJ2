import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Details({ leverancier }) {
    const rows = [
        { label: 'Naam', value: leverancier.naam },
        { label: 'Contactpersoon', value: leverancier.contactPersoon },
        { label: 'Leveranciernummer', value: leverancier.leverancierNummer },
        { label: 'Mobiel', value: leverancier.mobiel },
        { label: 'Straatnaam', value: leverancier.straat },
        { label: 'Huisnummer', value: leverancier.huisnummer },
        { label: 'Postcode', value: leverancier.postcode },
        { label: 'Stad', value: leverancier.stad },
    ];

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl leading-tight font-semibold text-gray-800 dark:text-gray-200">
                    Leverancier Details
                </h2>
            }
        >
            <Head title={`Leverancier Details - ${leverancier.naam}`} />

            <div className="py-12">
                <div className="mx-auto max-w-3xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6">
                            {/* Tabel conform Wireframe-03 */}
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-gray-200 border border-gray-200 dark:divide-gray-700 dark:border-gray-700">
                                    <tbody className="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        {rows.map((row) => (
                                            <tr key={row.label}>
                                                <th className="w-1/3 bg-gray-50 px-6 py-3.5 text-left text-sm font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                                    {row.label}
                                                </th>
                                                <td className="px-6 py-3.5 text-sm text-gray-900 dark:text-gray-100">
                                                    {row.value || '-'}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>

                            {/* Knoppen conform Wireframe-03: Wijzig (links), terug & home (rechts) */}
                            <div className="mt-8 flex items-center justify-between">
                                <Link
                                    href={route('leveranciers.edit', leverancier.id)}
                                    className="inline-flex items-center rounded-md bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none"
                                >
                                    Wijzig
                                </Link>

                                <div className="flex gap-3">
                                    <Link
                                        href={route('leveranciers.wijzigen.index')}
                                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                    >
                                        terug
                                    </Link>
                                    <Link
                                        href={route('dashboard')}
                                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                    >
                                        home
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

