import Pagination from '@/Components/Pagination';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

export default function Overzicht({
    producten,
    pagination,
    allergenen,
    selectedAllergeenId,
}) {
    const [allergeenId, setAllergeenId] = useState(
        selectedAllergeenId ? String(selectedAllergeenId) : '',
    );

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(
            route('allergenen.index'),
            allergeenId ? { allergeenId } : {},
            { preserveState: true },
        );
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl leading-tight font-semibold text-gray-800 dark:text-gray-200">
                    Overzicht Allergenen
                </h2>
            }
        >
            <Head title="Overzicht Allergenen" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6">
                            {/* Filter balk conform Wireframe-02 */}
                            <form
                                onSubmit={handleFilter}
                                className="mb-6 flex flex-wrap items-center gap-4"
                            >
                                <label
                                    htmlFor="allergeenId"
                                    className="text-sm font-medium text-gray-700 dark:text-gray-300"
                                >
                                    Allergeen:
                                </label>
                                <select
                                    id="allergeenId"
                                    name="allergeenId"
                                    value={allergeenId}
                                    onChange={(e) =>
                                        setAllergeenId(e.target.value)
                                    }
                                    className="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                                >
                                    <option value="">Alle allergenen</option>
                                    {allergenen.map((allergeen) => (
                                        <option
                                            key={allergeen.id}
                                            value={allergeen.id}
                                        >
                                            {allergeen.naam}
                                        </option>
                                    ))}
                                </select>
                                <button
                                    type="submit"
                                    className="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none"
                                >
                                    Maak Selectie
                                </button>
                            </form>

                            {/* Tabel conform Wireframe-02 */}
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-gray-200 border border-gray-200 dark:divide-gray-700 dark:border-gray-700">
                                    <thead className="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Naam Product
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Naam Allergeen
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Omschrijving
                                            </th>
                                            <th className="px-6 py-3 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                Aantal Aanwezig
                                            </th>
                                            <th className="px-6 py-3 text-center text-xs font-semibold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                                info
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        {producten.length > 0 ? (
                                            producten.map((item) => (
                                                <tr
                                                    key={`${item.productId}-${item.allergeenId}`}
                                                    className="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
                                                >
                                                    <td className="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900 dark:text-gray-100">
                                                        {item.naamProduct}
                                                    </td>
                                                    <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                        {item.naamAllergeen}
                                                    </td>
                                                    <td className="px-6 py-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300">
                                                        {item.omschrijving}
                                                    </td>
                                                    <td className="px-6 py-4 text-sm font-semibold whitespace-nowrap text-gray-900 dark:text-gray-100">
                                                        {item.aantalAanwezig !==
                                                        null
                                                            ? item.aantalAanwezig
                                                            : 0}
                                                    </td>
                                                    <td className="px-6 py-4 text-center whitespace-nowrap">
                                                        <Link
                                                            href={route(
                                                                'allergenen.leverancier',
                                                                item.productId,
                                                            )}
                                                            className="inline-flex h-7 w-7 items-center justify-center rounded-full bg-indigo-50 text-sm font-bold text-indigo-600 transition hover:bg-indigo-100 hover:text-indigo-800 dark:bg-gray-700 dark:text-indigo-400 dark:hover:bg-gray-600"
                                                            title={`Leverancier gegevens van ${item.naamProduct}`}
                                                        >
                                                            ?
                                                        </Link>
                                                    </td>
                                                </tr>
                                            ))
                                        ) : (
                                            <tr>
                                                <td
                                                    colSpan="5"
                                                    className="px-6 py-8 text-center text-sm text-gray-500 italic dark:text-gray-400"
                                                >
                                                    Geen producten met allergenen
                                                    gevonden.
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            {/* Server-side pagination (max 4 records per pagina) */}
                            <Pagination
                                pagination={pagination}
                                routeName="allergenen.index"
                                routeParams={
                                    selectedAllergeenId
                                        ? { allergeenId: selectedAllergeenId }
                                        : {}
                                }
                            />

                            {/* Knop Home rechtsonder */}
                            <div className="mt-6 flex justify-end">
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
