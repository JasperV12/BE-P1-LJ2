import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function LeverancierGegevens({ leverancier }) {
    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl leading-tight font-semibold text-gray-800 dark:text-gray-200">
                    Overzicht Leverancier gegevens
                </h2>
            }
        >
            <Head
                title={`Overzicht Leverancier gegevens - ${leverancier.naamLeverancier}`}
            />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6">
                            {/* Tabel conform Wireframe-03 en Wireframe-04 */}
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-gray-200 border border-gray-200 dark:divide-gray-700 dark:border-gray-700">
                                    <thead className="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Naam Leverancier
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Contactpersoon
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Mobiel
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Stad
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Straat
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Huisnummer
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr>
                                            <td className="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900 dark:text-gray-100">
                                                {leverancier.naamLeverancier}
                                            </td>
                                            <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                {leverancier.contactPersoon}
                                            </td>
                                            <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                {leverancier.mobiel}
                                            </td>

                                            {leverancier.heeftAdresgegevens ? (
                                                <>
                                                    <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                        {leverancier.stad}
                                                    </td>
                                                    <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                        {leverancier.straat}
                                                    </td>
                                                    <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                        {leverancier.huisnummer}
                                                    </td>
                                                </>
                                            ) : (
                                                <td
                                                    colSpan="3"
                                                    className="px-6 py-4 text-center text-sm font-medium text-amber-700 italic dark:text-amber-300"
                                                >
                                                    Er zijn geen adresgegevens
                                                    bekent
                                                </td>
                                            )}
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {/* Navigatieknoppen rechtsonder */}
                            <div className="mt-6 flex justify-end gap-3">
                                <Link
                                    href={route('allergenen.index')}
                                    className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    Terug
                                </Link>
                                <Link
                                    href={route('dashboard')}
                                    className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    Home
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
