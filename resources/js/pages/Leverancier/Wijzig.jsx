import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Wijzig({ leverancier }) {
    const { flash, errors } = usePage().props;
    const [countdown, setCountdown] = useState(3);

    const successMessage = flash?.successMessage;
    const errorMessage = flash?.errorMessage;
    const hasNotification = Boolean(successMessage || errorMessage);

    const { data, setData, put, processing } = useForm({
        naam: leverancier.naam ?? '',
        contactPersoon: leverancier.contactPersoon ?? '',
        leverancierNummer: leverancier.leverancierNummer ?? '',
        mobiel: leverancier.mobiel ?? '',
        straat: leverancier.straat ?? '',
        huisnummer: leverancier.huisnummer ?? '',
        postcode: leverancier.postcode ?? '',
        stad: leverancier.stad ?? '',
    });

    // Scenario 01 & Scenario 02: Na melding binnen 3 seconden doorsturen naar Leverancier Details
    useEffect(() => {
        if (hasNotification) {
            setCountdown(3);
            const timer = setInterval(() => {
                setCountdown((prev) => {
                    if (prev <= 1) {
                        clearInterval(timer);
                        router.visit(route('leveranciers.details', leverancier.id));
                        return 0;
                    }
                    return prev - 1;
                });
            }, 1000);

            return () => clearInterval(timer);
        }
    }, [hasNotification, leverancier.id]);

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('leveranciers.update', leverancier.id));
    };

    const fields = [
        { key: 'naam', label: 'Naam:' },
        { key: 'contactPersoon', label: 'Contactpersoon:' },
        { key: 'leverancierNummer', label: 'Leveranciernummer:' },
        { key: 'mobiel', label: 'Mobiel:' },
        { key: 'straat', label: 'Straatnaam:' },
        { key: 'huisnummer', label: 'Huisnummer:' },
        { key: 'postcode', label: 'Postcode:' },
        { key: 'stad', label: 'Stad:' },
    ];

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <h2 className="text-xl leading-tight font-semibold text-gray-800 dark:text-gray-200">
                        Wijzig Leveranciergegevens
                    </h2>
                    {hasNotification && (
                        <span className="text-sm font-medium text-indigo-600 dark:text-indigo-400">
                            Doorsturen naar Leverancier Details in {countdown}s...
                        </span>
                    )}
                </div>
            }
        >
            <Head title={`Wijzig Leveranciergegevens - ${leverancier.naam}`} />

            <div className="py-12">
                <div className="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">
                    {/* Scenario 01: Succesmelding */}
                    {successMessage && (
                        <div className="rounded-md border border-green-300 bg-green-50 p-4 shadow-sm dark:border-green-800 dark:bg-green-950/60">
                            <p className="text-sm font-semibold text-green-800 dark:text-green-200">
                                {successMessage}
                            </p>
                            <p className="mt-1 text-xs text-green-700 dark:text-green-300">
                                Je wordt over {countdown} seconden doorgestuurd naar de pagina Leverancier Details.
                            </p>
                        </div>
                    )}

                    {/* Scenario 02: Technische storing melding */}
                    {errorMessage && (
                        <div className="rounded-md border border-red-300 bg-red-50 p-4 shadow-sm dark:border-red-800 dark:bg-red-950/60">
                            <p className="text-sm font-semibold text-red-800 dark:text-red-200">
                                {errorMessage}
                            </p>
                            <p className="mt-1 text-xs text-red-700 dark:text-red-300">
                                Je wordt over {countdown} seconden doorgestuurd naar de pagina Leverancier Details.
                            </p>
                        </div>
                    )}

                    {/* Formulier conform Wireframe-04 */}
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6">
                            <form onSubmit={handleSubmit} className="space-y-4">
                                {fields.map((field) => (
                                    <div
                                        key={field.key}
                                        className="grid grid-cols-1 items-center gap-2 sm:grid-cols-3"
                                    >
                                        <label
                                            htmlFor={field.key}
                                            className="text-sm font-medium text-gray-700 dark:text-gray-300"
                                        >
                                            {field.label}
                                        </label>
                                        <div className="sm:col-span-2">
                                            <input
                                                id={field.key}
                                                name={field.key}
                                                type="text"
                                                required
                                                value={data[field.key]}
                                                onChange={(e) => setData(field.key, e.target.value)}
                                                className="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            />
                                            {errors?.[field.key] && (
                                                <p className="mt-1 text-xs text-red-600 dark:text-red-400">
                                                    {errors[field.key]}
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                ))}

                                {/* Knoppen conform Wireframe-04: Sla Op (links), terug & home (rechts) */}
                                <div className="mt-8 flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="inline-flex items-center rounded-md bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none disabled:opacity-50"
                                    >
                                        Sla Op
                                    </button>

                                    <div className="flex gap-3">
                                        <Link
                                            href={route('leveranciers.details', leverancier.id)}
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
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

